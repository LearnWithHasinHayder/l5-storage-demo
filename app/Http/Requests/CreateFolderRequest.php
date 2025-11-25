<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateFolderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'folder_name' => 'required|string|min:1|max:100|regex:/^[a-zA-Z0-9\-_\s]+$/',
            'parent_folder' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\-\_\/]*$/'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'folder_name.required' => 'Please provide a folder name.',
            'folder_name.string' => 'Folder name must be text.',
            'folder_name.min' => 'Folder name must be at least 1 character long.',
            'folder_name.max' => 'Folder name cannot exceed 100 characters.',
            'folder_name.regex' => 'Folder name can only contain letters, numbers, spaces, hyphens, and underscores.',
            'parent_folder.regex' => 'Parent folder path contains invalid characters.',
            'parent_folder.max' => 'Parent folder path is too long.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'folder_name' => 'folder name',
            'parent_folder' => 'parent folder'
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $this->session()->flash('error', 'Folder creation failed: ' . $validator->errors()->first());
        parent::failedValidation($validator);
    }
}
