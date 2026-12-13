<?php
// [FILE BARU] app/Http/Requests/StoreMaterialRequest.php

namespace App\Http\Requests;

use App\Models\Material;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'subject_id' => ['required', 'integer', 'exists:subjects,id'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'class_level' => ['required', 'string', Rule::in(array_keys(Material::CLASS_LEVELS))],
            'file' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'max:10240',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip',
            ],
            'status' => ['required', 'in:draft,publish'],
        ];
    }
}