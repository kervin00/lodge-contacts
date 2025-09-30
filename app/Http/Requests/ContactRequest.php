<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'     => 'required|string|min:2|max:255',
            'email'    => 'required|email|max:255|unique:contacts,email,' . $this->id,
            'notes'    => 'nullable|string|max:2000',
            'birthday' => 'nullable|date',
            'image'    => 'nullable|image|max:2048',
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'name'     => 'full name',
            'email'    => 'email address',
            'notes'    => 'notes',
            'birthday' => 'birthday',
            'image'    => 'contact photo',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'  => 'Please enter the contact’s name.',
            'email.required' => 'An email is required for each contact.',
            'email.unique'   => 'This email is already assigned to another contact.',
            'image.image'    => 'The contact photo must be an image file.',
            'image.max'      => 'The contact photo may not be larger than 2MB.',
        ];
    }
}
