<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\AnnouncementRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class AnnouncementCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class AnnouncementCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\ReviseOperation\ReviseOperation;
    //use \Backpack\ActivityLog\Http\Controllers\Operations\ModelActivityOperation;
    //use \Backpack\ActivityLog\Http\Controllers\Operations\EntryActivityOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\CloneOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Announcement::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/announcement');
        CRUD::setEntityNameStrings('announcement', 'announcements');

        if (backpack_user()->isStudent()) {
            $this->crud->denyAccess(['list', 'create', 'update', 'delete', 'show']);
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
        CRUD::column('title');
        CRUD::column('message')->limit(50);
        CRUD::column('expiry_date')->type('date');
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
            'title' => 'required|min:2|max:255',
            'message' => 'required',
            'expiry_date' => 'required|date|after_or_equal:today',
        ]);

        CRUD::addField(['name' => 'title', 'type' => 'text']);
        CRUD::addField(['name' => 'expiry_date', 'type' => 'date', 'label' => 'Expiry Date']);
        CRUD::addField(['name' => 'message', 'type' => 'textarea']);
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
