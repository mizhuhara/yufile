<?php

namespace App\Http\Requests\File;

use Illuminate\Foundation\Http\FormRequest;

class UploadFileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'file'      => [
                'required',
                'file',
                'max:51200', // 50 MB
                'mimes:pdf,jpg,jpeg,png,gif,webp,bmp,svg,doc,docx,xls,xlsx,ppt,pptx,zip,rar,7z,tar,gz',
            ],
            'tool_name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'file.required'  => 'File wajib diunggah.',
            'file.file'      => 'Input harus berupa file.',
            'file.max'       => 'Ukuran file tidak boleh lebih dari 50MB.',
            'file.mimes'     => 'Format file tidak didukung.',
            'tool_name.required' => 'Nama tool wajib disertakan.',
        ];
    }
}
