<?php

namespace App\Models;

use Storage;
use Illuminate\Database\Eloquent\Model;
use Backpack\CRUD\app\Models\Traits\CrudTrait;

class Contact extends Model
{
    use CrudTrait;

    protected $fillable = [
        'name',
        'email',
        'image',
        'note',
        'status',
    ];

    public function setImageAttribute($value)
{
    $attribute_name = "image";
    $disk = "public";
    $destination_path = "uploads/contacts";

    // If the image was erased
    if ($value == null) {
        Storage::disk($disk)->delete($this->{$attribute_name});
        $this->attributes[$attribute_name] = null;
        return;
    }

    // If a file was uploaded, move it to the right place
    if (is_file($value)) {
        $filename = $value->hashName();
        $value->storeAs($destination_path, $filename, $disk);
        $this->attributes[$attribute_name] = $destination_path.'/'.$filename;
        return;
    }

    // Otherwise, just store the path
    $this->attributes[$attribute_name] = $value;
}
}
