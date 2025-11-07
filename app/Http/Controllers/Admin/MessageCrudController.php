<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\MessageRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class MessageCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class MessageCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Message::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/message');
        CRUD::setEntityNameStrings('message', 'messages');

        $this->crud->denyAccess(['create', 'update', 'delete']);
        if (backpack_user()->isStudent()) {
            $this->crud->denyAccess(['list', 'show']);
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
        CRUD::addColumn([
            'name'  => 'subject',
            'label' => 'Subject',
            'limit' => 1000, // <-- Add this line
        ]);
        CRUD::column('sender')->label('Sent By');
        CRUD::column('created_at')->label('Sent At');
    }

    protected function setupShowOperation()
    {
        CRUD::addColumn([
            'name'  => 'subject',
            'label' => 'Subject',
            'limit' => 1000, // <-- Add this line
        ]);
        CRUD::column('sender')->label('Sent By');
        CRUD::column('created_at')->label('Sent At');

        // Show the full message body
        CRUD::addColumn([
            'name'  => 'body',
            'label' => 'Message Body',
            'type'  => 'custom_html',
            'value' => function($entry) {
                // nl2br renders the line breaks, e() prevents XSS attacks
                return nl2br(e($entry->body));
            }
        ]);

        // Show the list of students who received it
        CRUD::addColumn([
            'name'    => 'recipients',
            'label'   => 'Recipients',
            'type'    => 'custom_html',
            'value'   => function($entry) {
                if ($entry->recipients->isEmpty()) {
                    return 'No recipients found (or still sending).';
                }

                $list = '<ul>';
                foreach ($entry->recipients as $student) {
                    $name = e($student->name);
                    $id = e($student->student_id_number);
                    $list .= "<li>{$name} (ID: {$id})</li>";
                }
                $list .= '</ul>';
                return $list;
            }
        ]);
    }
}
