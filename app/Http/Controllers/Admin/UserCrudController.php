<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

/**
 * Class UserCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    //use \Backpack\ActivityLog\Http\Controllers\Operations\ModelActivityOperation;
    //use \Backpack\ActivityLog\Http\Controllers\Operations\EntryActivityOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CloneOperation;
    //use \Backpack\ReviseOperation\ReviseOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\User::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user');
        CRUD::setEntityNameStrings('user', 'users');
        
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

        CRUD::column('name');
        CRUD::column('student_id_number')->label('Student ID');
        CRUD::column('email');
        CRUD::column('password');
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
}
