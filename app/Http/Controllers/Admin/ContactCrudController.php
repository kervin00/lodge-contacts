<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\ContactRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class ContactCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class ContactCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     *
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Contact::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/contact');
        CRUD::setEntityNameStrings('contact', 'contacts');
    }

    /**
     * Define what happens when the List operation is loaded.
     *
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('name')->label('Full Name');
        CRUD::column('email')->label('Email Address');

        // Show thumbnail image in list view
        CRUD::addColumn([
            'name'   => 'image',
            'label'  => 'Photo',
            'type'   => 'image',
            'prefix' => 'storage/',
            'height' => '50px',
            'width'  => '50px',
        ]);

        // Extra fancy column: show created_at as time ago
        CRUD::addColumn([
            'name'  => 'created_at',
            'label' => 'Added',
            'type'  => 'datetime',
            'format' => 'MMM DD, YYYY HH:mm',
        ]);

        // Enable export buttons (CSV, XLS)
        $this->crud->enableExportButtons();

        // Simple text filter for name
        $this->crud->addFilter([
            'type' => 'text',
            'name' => 'name',
            'label'=> 'Name'
        ], false, function($value) {
            $this->crud->addClause('where', 'name', 'LIKE', "%$value%");
        });
    }

    /**
     * Define what happens when the Create operation is loaded.
     *
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(ContactRequest::class);
        CRUD::field('name')->type('text');
        CRUD::field('email')->type('email');

        CRUD::addField([
            'name'   => 'image',
            'label'  => 'Contact Photo',
            'type'   => 'upload',
            'upload' => true,
            'disk'   => 'public',
        ]);

        // WYSIWYG editor for notes (fancy Backpack field)
        CRUD::addField([
            'name'  => 'notes',
            'label' => 'Notes',
            'type'  => 'summernote', // or 'ckeditor'
        ]);

        // Date picker
        CRUD::addField([
            'name'  => 'birthday',
            'label' => 'Birthday',
            'type'  => 'date_picker',
            'date_picker_options' => [
                'todayBtn' => 'linked',
                'format'   => 'yyyy-mm-dd',
            ],
        ]);

        // File upload (photo)
        CRUD::addField([
            'name'   => 'image',
            'label'  => 'Contact Photo',
            'type'   => 'upload',
            'upload' => true,
            'disk'   => 'public',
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
}
