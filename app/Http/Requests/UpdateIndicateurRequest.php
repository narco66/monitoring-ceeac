<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIndicateurRequest extends FormRequest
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
            'code' => ['nullable', 'string', 'max:50'],
            'libelle' => ['required', 'string'],
            'unite' => ['required', 'string', 'max:50'],
            'formule' => ['nullable', 'string'],
            'periodicite' => ['required', 'in:MENSUEL,TRIMESTRIEL,SEMESTRIEL,ANNUEL'],
            'source_verification' => ['required', 'string'],
            'responsable_structure_id' => ['required', 'exists:structures,id'],
            'responsable_user_id' => ['nullable', 'exists:users,id'],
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
            if (!$element || $element->niveau !== 'A') {
                $validator->errors()->add('pap_element_id', 'L indicateur doit etre rattache a une activite.');
            }

            $responsableStructureId = $this->input('responsable_structure_id');
            if ($element && $responsableStructureId && (int) $element->responsable_structure_id !== (int) $responsableStructureId) {
                $validator->errors()->add('responsable_structure_id', 'Structure non conforme a l activite.');
            }

            $responsableUserId = $this->input('responsable_user_id');
            if ($responsableUserId && $responsableStructureId) {
                $user = \App\Models\User::find($responsableUserId);
                if (!$user || (int) $user->structure_id !== (int) $responsableStructureId) {
                    $validator->errors()->add('responsable_user_id', 'Responsable operationnel hors structure.');
                }
            }

            $currentUser = $this->user();
            if ($currentUser && !$currentUser->hasGlobalAccess()) {
                if ($responsableStructureId && (int) $responsableStructureId !== (int) $currentUser->structure_id) {
                    $validator->errors()->add('responsable_structure_id', 'Structure hors perimetre.');
                }
            }

            $indicateur = $this->route('indicateur');
            if ($indicateur && $papElementId && (int) $indicateur->pap_element_id !== (int) $papElementId) {
                $validator->errors()->add('pap_element_id', 'Modification de l element PAP interdite.');
            }
        });
    }
}
