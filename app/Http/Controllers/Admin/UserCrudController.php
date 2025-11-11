<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Message;
use App\Models\MessageLog;
use App\Jobs\SendBulkEmailJob;

use Illuminate\Support\Facades\Hash; 

/**
 * Class UserCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation { store as traitStore; }
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation { update as traitUpdate; }
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;


    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(User::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user');
        CRUD::setEntityNameStrings('user', 'users');
        $this->crud->enableExportButtons();
        
        if (backpack_user()->isStudent()) {
            // Completely block access to the user management list
            $this->crud->denyAccess(['create', 'update', 'delete']);
            CRUD::addClause('where', 'id', backpack_user()->id);
        }

        if (!backpack_user()->isSuperAdmin()) {
            CRUD::addClause('where', 'role', 'student');
        }
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        $this->crud->addButtonFromView('top', 'import_students', 'import_students_button', 'end');
        $this->crud->addButtonFromView('top', 'bulk_email', 'bulk_email_button', 'end');
        $this->crud->orderBy('name', 'asc');
        CRUD::column('name');
        CRUD::column('student_id_number')->label('Student ID');
        CRUD::column('email');
        CRUD::addColumn([
            'name' => 'role', 'label' => 'Role', 'type' => 'custom_html',
            'value' => function($entry) {
                if ($entry->role === 'superadmin') return '<span class="badge badge-dark">Super Admin</span>';
                if ($entry->role === 'admin') return '<span class="badge badge-danger">Admin</span>';
                return '<span class="badge badge-primary">Student</span>';
            }
        ]);
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(\App\Http\Requests\UserRequest::class);
        CRUD::addField(['name' => 'name', 'label' => 'Name', 'type' => 'text']);
        CRUD::addField(['name' => 'student_id_number', 'label' => 'Student ID', 'type' => 'text', 'hint' => 'Leave empty for admins.']);
        CRUD::addField(['name' => 'email', 'label' => 'Email', 'type' => 'email']);
        CRUD::addField(['name' => 'password', 'label' => 'Password', 'type' => 'password']);

        $roles = ['student' => 'Student'];
        if (backpack_user()->isSuperAdmin()) {
            $roles['admin'] = 'Administrator';
            $roles['superadmin'] = 'Super Administrator';
        }
        CRUD::addField(['name' => 'role', 'label' => "Role", 'type' => 'select_from_array', 'options' => $roles, 'allows_null' => false, 'default' => 'student']);
    }

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function showUploadForm()
    {
        // Ensure only users who can create users can see this form
        $this->crud->hasAccessOrFail('create');
        
        $data['crud'] = $this->crud;
        $data['title'] = 'Upload Students';

        return view('admin.users.upload_form', $data);
    }

    public function handleUpload(Request $request)
    {
        $this->crud->hasAccessOrFail('create');

        $request->validate([
            'students_file' => 'required|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('students_file'));
            \Alert::success('Students imported successfully.')->flash();
            return redirect()->to($this->crud->route);
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
             // Catch validation errors from the Excel file itself
             $failures = $e->failures();
             $message = 'Import failed. Row ' . $failures[0]->row() . ': ' . $failures[0]->errors()[0];
             \Alert::error($message)->flash();
             return redirect()->back();
        } catch (\Exception $e) {
            \Alert::error('Error importing students: ' . $e->getMessage())->flash();
            return redirect()->back();
        }
    }

    public function getBulkEmailForm()
    {
        // Only admins/superadmins
        if (!backpack_user()->isAdmin() && !backpack_user()->isSuperAdmin()) {
            abort(403);
        }

        $data['crud'] = $this->crud;
        $data['title'] = 'Send Bulk Email';
        $data['students'] = User::where('role', 'student')->get();
        return view('admin.users.bulk_email_form', $data);
    }

    public function postBulkEmailForm(Request $request)
    {
        if (!backpack_user()->isAdmin() && !backpack_user()->isSuperAdmin()) {
            abort(403);
        }

        $request->validate([
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'recipients' => 'nullable|array',
        ]);

        // 1. Save the master message
        $message = Message::create([
            'user_id' => backpack_user()->id,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        // 2. Determine recipient list
        if ($request->has('all_students')) {
            $recipients = User::where('role', 'student')->get();
        } else {
            $recipients = User::whereIn('id', $request->recipients ?? [])->get();
        }

        // 3. Log and dispatch jobs
        foreach ($recipients as $recipient) {
            MessageLog::create([
                'message_id' => $message->id,
                'user_id' => $recipient->id,
            ]);
            SendBulkEmailJob::dispatch($recipient, $message);
        }

        \Alert::success(count($recipients) . ' emails are being sent.')->flash();
        return redirect()->to($this->crud->route);
    }

    /**
     * Override the Store (Create) method.
     */
    public function store()
    {
        $this->crud->setRequest($this->crud->validateRequest());
        $request = $this->crud->getRequest();

        // Manually hash the password
        $hashedPassword = Hash::make($request->input('password'));
        
        // Put the hashed password back into the request
        $request->request->set('password', $hashedPassword);
        
        // Call the original trait store method
        return $this->traitStore();
    }

    /**
     * Override the Update method.
     */
    public function update()
    {
        $this->crud->setRequest($this->crud->validateRequest());
        $request = $this->crud->getRequest();

        // Check if a new password was provided
        if ($request->input('password')) {
            // Manually hash the new password
            $hashedPassword = Hash::make($request->input('password'));
            $request->request->set('password', $hashedPassword);
        } else {
            // If password field is empty, remove it from the request
            // This prevents it from overwriting the existing password with null
            $request->request->remove('password');
        }

        // Call the original trait update method
        return $this->traitUpdate();
    }

    protected function setupShowOperation()
    {
        // Eager-load the grades and their modules to prevent N+1 queries
        $this->crud->with(['grades.module']);

        CRUD::column('name');
        CRUD::column('student_id_number')->label('Student ID');
        CRUD::column('email');

        // --- Add this block to display all grades ---
        CRUD::addColumn([
            'name'  => 'grades',
            'label' => 'All Grades',
            'type'  => 'custom_html',
            'value' => function($entry) {
                // $entry is the User object

                if ($entry->grades->isEmpty()) {
                    return '<p>No grades have been entered for this student.</p>';
                }

                // Sort grades by the module's sequence order
                $sortedGrades = $entry->grades->sortBy(function($grade) {
                    return $grade->module->sequence_order ?? 0;
                });

                // Build an HTML table
                $html = '<table class="table table-sm table-striped">';
                $html .= '<thead><tr><th>Module</th><th>Score</th></tr></thead>';
                $html .= '<tbody>';

                foreach ($sortedGrades as $grade) {
                    $moduleName = $grade->module ? e($grade->module->name) : 'N/A';
                    
                    // Use the 'formattedScore' accessor we created
                    $score = e($grade->formattedScore);
                    
                    $html .= "<tr><td>{$moduleName}</td><td>{$score}</td></tr>";
                }

                $html .= '</tbody></table>';
                return $html;
            }
        ]);
    }
}
