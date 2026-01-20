<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHypotheseRequest extends FormRequest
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
            'pap_element_id' => ['required', 'exists:pap_elements,id'],
            'libelle' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'categorie' => ['nullable', 'in:INSTITUTIONNEL,FINANCIER,OPERATIONNEL,TECHNIQUE,EXOGENE'],
            'responsable_structure_id' => ['required', 'exists:structures,id'],
            'responsable_user_id' => ['nullable', 'exists:users,id'],
            'statut' => ['nullable', 'in:S0,S1,S2,S3,S4,S5,S6'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $papElementId = $this->input('pap_element_id');
            if (!$papElementId) {
                return;
            }

            $element = \App\Models\PapElement::find($papElementId);
            if (!$element) {
                $validator->errors()->add('pap_element_id', 'Element PAP invalide.');
                return;
            }

            if ((int) $this->input('responsable_structure_id') !== (int) $element->responsable_structure_id) {
                $validator->errors()->add('responsable_structure_id', 'Responsable non conforme a la structure de l element.');
            }

            $responsableUserId = $this->input('responsable_user_id');
            if ($responsableUserId) {
                $user = \App\Models\User::find($responsableUserId);
                if (!$user || (int) $user->structure_id !== (int) $this->input('responsable_structure_id')) {
                    $validator->errors()->add('responsable_user_id', 'Responsable operationnel hors structure.');
                }
            }

            $user = $this->user();
            if ($user && !$user->hasGlobalAccess()) {
                if ((int) $this->input('responsable_structure_id') !== (int) $user->structure_id) {
                    $validator->errors()->add('responsable_structure_id', 'Responsable hors perimetre structure.');
                }
            }

            $hypothese = $this->route('hypothese');
            if ($hypothese && $papElementId && (int) $hypothese->pap_element_id !== (int) $papElementId) {
                $validator->errors()->add('pap_element_id', 'Modification de l element PAP interdite.');
            }
        });
    }
}
