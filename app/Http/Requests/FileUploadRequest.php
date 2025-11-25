<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileUploadRequest extends FormRequest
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
            'files' => 'required|array|min:1|max:10',
            'files.*' => 'file|max:10240|mimes:jpg,jpeg,png,gif,bmp,webp,pdf,txt,doc,docx,xls,xlsx,ppt,pptx,zip,rar',
            'folder' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\-\_\/]+$/'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'files.required' => 'Please select at least one file to upload.',
            'files.array' => 'Invalid file selection.',
            'files.max' => 'You can upload maximum 10 files at once.',
            'files.*.file' => 'Selected item is not a valid file.',
            'files.*.max' => 'Each file must not exceed 10MB in size.',
            'files.*.mimes' => 'File type not supported. Allowed types: jpg, jpeg, png, gif, bmp, webp, pdf, txt, doc, docx, xls, xlsx, ppt, pptx, zip, rar.',
            'folder.regex' => 'Folder path contains invalid characters.',
            'folder.max' => 'Folder path is too long.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'files' => 'files',
            'folder' => 'folder'
        ];
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        $this->session()->flash('error', 'File upload validation failed: ' . $validator->errors()->first());
        parent::failedValidation($validator);
    }
}
