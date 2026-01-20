<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStructureRequest extends FormRequest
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
            'code' => ['nullable', 'string', 'max:50', 'unique:structures,code,' . $this->route('structure')?->id],
            'parent_id' => ['nullable', 'exists:structures,id'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $parentId = $this->input('parent_id');
            $currentId = $this->route('structure')?->id;
            if (!$parentId) {
                return;
            }

            if ($currentId && (int) $parentId === (int) $currentId) {
                $validator->errors()->add('parent_id', 'Une structure ne peut pas etre son propre parent.');
                return;
            }

            $exists = \App\Models\Structure::query()
                ->where('id', $parentId)
                ->exists();
            if (!$exists) {
                $validator->errors()->add('parent_id', 'Parent invalide.');
                return;
            }

            if ($currentId) {
                $cursorId = (int) $parentId;
                $visited = [];
                while ($cursorId && !in_array($cursorId, $visited, true)) {
                    if ($cursorId === (int) $currentId) {
                        $validator->errors()->add('parent_id', 'Parent invalide (cycle detecte).');
                        break;
                    }
                    $visited[] = $cursorId;
                    $cursorId = (int) \App\Models\Structure::query()
                        ->where('id', $cursorId)
                        ->value('parent_id');
                }
            }
        });
    }
}
