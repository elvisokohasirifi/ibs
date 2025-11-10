<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CourseMaterialRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

use Illuminate\Support\Facades\Auth; // Import Auth facade

/**
 * Class CourseMaterialCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CourseMaterialCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\ReviseOperation\ReviseOperation;

    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation { store as traitStore; }

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\CourseMaterial::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/course-material');
        CRUD::setEntityNameStrings('course material', 'course materials');

        if (backpack_user()->isStudent()) {
            $this->crud->denyAccess(['create', 'update', 'delete']);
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
        CRUD::column('module');
        CRUD::column('title');
        CRUD::addColumn([
            'name'      => 'file_path', // The db column name
            'label'     => 'File',
            'type'      => 'custom_html',
            'value'     => function($entry) {
                if (empty($entry->file_path)) {
                    return '-';
                }

                // The asset() helper builds a URL to your public folder.
                // We construct the path you defined in your mutator.
                $url = asset('uploads/course-materials/' . $entry->file_path);

                return '<a href="'. $url .'" target="_blank" rel="noopener noreferrer">
                            <i class="la la-download"></i> View File
                        </a>';
            }
        ]);
        CRUD::column('description');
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
            'title' => 'required|min:5|max:255',
            'file_path' => 'required',
            'module_id' => 'required',
        ]);

        CRUD::addField([
            'label'     => "Module",
            'type'      => 'select',
            'name'      => 'module_id', // The actual database column
            'entity'    => 'module',    // The relationship method on the model
            'model'     => "App\Models\Module", // The related model
            'attribute' => 'name',      // The attribute to show in the dropdown
        ]);
        CRUD::addField(['name' => 'title', 'type' => 'text']);
        CRUD::addField(['name' => 'description', 'type' => 'textarea']);
        CRUD::addField([
            'name'      => 'file_path',
            'label'     => 'Upload Material',
            'type'      => 'upload',
            'upload'    => true,     
            //'disk'      => 'uploads', 
        ]);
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

    public function store()
    {
        // Add the current user's ID to the request data before saving
        $this->crud->setRequest($this->crud->validateRequest());
        $this->crud->getRequest()->request->add(['user_id' => backpack_user()->id]);

        // Call the original store method
        return $this->traitStore();
    }
}
