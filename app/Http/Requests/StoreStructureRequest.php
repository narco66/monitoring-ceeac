<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStructureRequest extends FormRequest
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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', 'string', 'max:50'],
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', 'unique:structures,code'],
            'parent_id' => ['nullable', 'exists:structures,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $parentId = $this->input('parent_id');
            if (!$parentId) {
                return;
            }

            $exists = \App\Models\Structure::query()
                ->where('id', $parentId)
                ->exists();
            if (!$exists) {
                $validator->errors()->add('parent_id', 'Parent invalide.');
            }
        });
    }
}
