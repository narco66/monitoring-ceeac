<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePapElementRequest extends FormRequest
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
            'annee_pap_id' => ['required', 'exists:annee_paps,id'],
            'parent_id' => ['nullable', 'exists:pap_elements,id'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pap_elements', 'code')
                    ->where('annee_pap_id', $this->input('annee_pap_id'))
                    ->ignore($this->route('papElement')?->id),
            ],
            'niveau' => ['required', 'in:OG,OD,AXE,P,SP,A,TACHE'],
            'libelle' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'responsable_structure_id' => ['required', 'exists:structures,id'],
            'responsable_user_id' => ['nullable', 'exists:users,id'],
            'ordre' => ['nullable', 'integer', 'min:0'],
            'date_debut_prevue' => ['nullable', 'date'],
            'date_fin_prevue' => ['nullable', 'date', 'after_or_equal:date_debut_prevue'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $niveau = $this->input('niveau');
            $parentId = $this->input('parent_id');
            $anneePapId = $this->input('annee_pap_id');
            $currentId = $this->route('papElement')?->id;
            $user = $this->user();

            if ($niveau === 'OG' && $parentId) {
                $validator->errors()->add('parent_id', 'Un objectif global ne peut pas avoir de parent.');
            }

            if ($niveau !== 'OG' && !$parentId) {
                $validator->errors()->add('parent_id', 'Un parent est requis pour ce niveau.');
            }

            if ($parentId && $currentId && (int) $parentId === (int) $currentId) {
                $validator->errors()->add('parent_id', 'Un element ne peut pas etre son propre parent.');
            }

            if ($parentId) {
                $parent = \App\Models\PapElement::find($parentId);
                if (!$parent || $parent->annee_pap_id != $anneePapId) {
                    $validator->errors()->add('parent_id', 'Le parent doit appartenir a la meme annee PAP.');
                }

                $map = [
                    'OD' => 'OG',
                    'AXE' => 'OD',
                    'P' => 'AXE',
                    'SP' => 'P',
                    'A' => 'SP',
                    'TACHE' => 'A',
                ];

                if (isset($map[$niveau]) && $parent && $parent->niveau !== $map[$niveau]) {
                    $validator->errors()->add('parent_id', 'Parent invalide pour le niveau selectionne.');
                }

                if ($user && !$user->hasGlobalAccess() && (int) $parent?->responsable_structure_id !== (int) $user->structure_id) {
                    $validator->errors()->add('parent_id', 'Parent hors perimetre structure.');
                }
            }

            if (in_array($niveau, ['A', 'TACHE'], true) && !$this->input('responsable_user_id')) {
                $validator->errors()->add('responsable_user_id', 'Un responsable operationnel est requis pour une activite ou une tache.');
            }

            $responsableUserId = $this->input('responsable_user_id');
            $responsableStructureId = $this->input('responsable_structure_id');
            if ($responsableUserId && $responsableStructureId) {
                $user = \App\Models\User::find($responsableUserId);
                if (!$user || (int) $user->structure_id !== (int) $responsableStructureId) {
                    $validator->errors()->add('responsable_user_id', 'Responsable operationnel hors structure.');
                }
            }
        });
    }
}
