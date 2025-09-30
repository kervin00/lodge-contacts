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

        // $this->crud->enableBulkActions();
        // $this->crud->addBulkDeleteButton();

        CRUD::addColumn([
            'name'   => 'image',
            'label'  => 'Photo',
            'type'   => 'image',
            'height' => '50px',
            'width'  => '50px',
            'disk'   => 'public',
        ]);

        // Extra fancy column: show created_at as time ago
        CRUD::addColumn([
            'name'  => 'created_at',
            'label' => 'Added',
            'type'  => 'datetime',
            'format' => 'MMM DD, YYYY HH:mm',
        ]);

        CRUD::addColumn([
            'name'    => 'note',
            'label'   => 'Note',
            'type'    => 'text',
            'escaped' => false, // <-- allow HTML rendering
        ]);

        CRUD::addColumn([
        'name'      => 'status',
        'label'     => 'Status',
        'type'      => 'closure',
        'function'  => function($entry) {
            $color = $entry->status === 'vip' ? 'green' : 'gray';
            $text  = strtoupper($entry->status);
            return "<span style='background-color: {$color}; color: white; padding: 2px 6px; border-radius: 4px;'>{$text}</span>";
        },
        'escaped' => false, // Allow HTML rendering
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
        CRUD::setValidation(ContactRequest::class);

        CRUD::field('name')->type('text');
        CRUD::field('email')->type('email');

        CRUD::addField([
            'name'   => 'image',
            'label'  => 'Contact Photo',
            'type'   => 'upload',   // upload moves file to storage
            'upload' => true,
            'disk'   => 'public',
        ]);

        CRUD::addField([
            'name'  => 'note',
            'label' => 'Note',
            'type'  => 'summernote', // or 'ckeditor'
            'options' => [],
        ]);

         // Status dropdown for Create/Update
        CRUD::addField([
            'name'    => 'status',
            'label'   => 'Status',
            'type'    => 'select_from_array',
            'options' => [
                'vip'     => 'VIP',
                'regular' => 'Regular',
            ],
            'allows_null' => false,
            'default'     => 'regular',
        ]);

    }

    protected function setupShowOperation()
    {
        CRUD::column('name')->label('Full Name');
        CRUD::column('email')->label('Email Address');
        CRUD::addColumn([
            'name'   => 'image',
            'label'  => 'Photo',
            'type'   => 'image',
            'height' => '50px',
            'width'  => '50px',
            'disk'   => 'public',
        ]);
        CRUD::addColumn([
            'name'    => 'note',
            'label'   => 'Note',
            'type'    => 'text',
            'escaped' => false, // <-- allow HTML rendering
        ]);

        CRUD::addColumn([
            'name'      => 'status',
            'label'     => 'Status',
            'type'      => 'closure',
            'function'  => function($entry) {
                $color = $entry->status === 'vip' ? 'green' : 'gray';
                $text  = strtoupper($entry->status);
                return "<span style='background-color: {$color}; color: white; padding: 4px 8px; border-radius: 4px;'>{$text}</span>";
            },
            'escaped' => false, // allow HTML
        ]);

        CRUD::addColumn([
            'name'  => 'created_at',
            'label' => 'Added',
            'type'  => 'datetime',
            'format' => 'MMM DD, YYYY HH:mm',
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
