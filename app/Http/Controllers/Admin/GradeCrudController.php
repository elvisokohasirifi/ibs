<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\GradeRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Imports\GradesImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\Models\Module;

/**
 * Class GradeCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class GradeCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\ReviseOperation\ReviseOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Grade::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/grade');
        CRUD::setEntityNameStrings('grade', 'grades');
        $this->crud->orderBy('module_id', 'desc');
        $this->crud->orderBy('score', 'desc');
        if (backpack_user()->isStudent()) {
            // Deny all actions that modify data
            $this->crud->denyAccess(['create', 'update', 'delete', 'show']);
            
            // Filter queries so they ONLY see rows belonging to their user ID
            $this->crud->addClause('where', 'user_id', backpack_user()->id);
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
        if (!backpack_user()->isStudent()) {
            $this->crud->addButtonFromView('top', 'upload_grades', 'upload_grades_button', 'end');
        }
        if (!backpack_user()->isStudent()) {
            CRUD::addColumn([
                'name'  => 'studentNameWithId', // This MUST match the accessor name (get[StudentNameWithId]Attribute)
                'label' => 'Student',
                'type'  => 'text',
                'limit' => '200',
                // Make it searchable
                'searchLogic' => function ($query, $column, $searchTerm) {
                    $query->orWhereHas('student', function ($q) use ($searchTerm) {
                        $q->where('name', 'like', '%'.$searchTerm.'%')
                          ->orWhere('student_id_number', 'like', '%'.$searchTerm.'%');
                    });
                },
            ]);
        }
        CRUD::column('module');
        CRUD::addColumn([
            'name'  => 'formattedScore', // This MUST match your accessor
            'label' => 'Score',
            'type'  => 'text',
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
        CRUD::setValidation([
            'module_id' => 'required',
            'student' => 'required',
            'score' => 'required',
        ]);
        CRUD::addField([
            'label'     => "Module",
            'type'      => 'select',
            'name'      => 'module_id', // The actual database column
            'entity'    => 'module',    // The relationship method on the model
            'model'     => "App\Models\Module", // The related model
            'attribute' => 'name',      // The attribute to show in the dropdown
        ]);
        CRUD::addField([
            'label' => "Student", 'type' => 'relationship', 'name' => 'student', 'attribute' => 'name',
            'options' => (function ($query) {
                 return $query->where('role', 'student')->get()->map(function($user) {
                    $user->name = $user->name . ' (ID: ' . ($user->student_id_number ?? 'N/A') . ')';
                    return $user;
                });
            }),
        ]);
        CRUD::addField(['name' => 'score', 'type' => 'number', 'attributes' => ['step' => '0.01']]);
        CRUD::addField(['name' => 'feedback', 'type' => 'textarea']);
    }

    public function showUploadForm() {
        $this->crud->hasAccessOrFail('create');
        $data['modules'] = Module::all();
        $data['crud'] = $this->crud;
        $data['title'] = 'Upload Grades';
        return view('admin.grades.upload_form', $data);
    }

    public function handleUpload(Request $request) {
        $this->crud->hasAccessOrFail('create');
        // exists:modules,id works fine with UUIDs
        $request->validate(['module_id' => 'required|exists:modules,id', 'grades_file' => 'required|mimes:xlsx,xls,csv']);
        try {
            Excel::import(new GradesImport($request->module_id), $request->file('grades_file'));
            \Alert::success('Grades uploaded successfully.')->flash();
            return redirect()->to($this->crud->route);
        } catch (\Exception $e) {
            \Alert::error('Error: ' . $e->getMessage())->flash();
            return redirect()->back();
        }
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
}
