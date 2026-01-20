<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlanningRequest extends FormRequest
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
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'periode_type' => ['nullable', 'in:JOUR,SEMAINE,MOIS,TRIMESTRE,ANNEE'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
            'duree' => ['nullable', 'integer', 'min:1'],
            'jalon' => ['nullable', 'boolean'],
            'progression' => ['nullable', 'integer', 'min:0', 'max:100'],
            'statut_execution' => ['nullable', 'in:NON_DEMARREE,EN_COURS,ACHEVEE,SUSPENDUE'],
        ];
    }

    public function prepareForValidation(): void
    {
        $debut = $this->input('date_debut');
        $fin = $this->input('date_fin');
        $duree = null;

        if ($debut && $fin) {
            try {
                $start = new \DateTime($debut);
                $end = new \DateTime($fin);
                $duree = $start->diff($end)->days + 1;
            } catch (\Exception $e) {
                $duree = null;
            }
        }

        $this->merge([
            'duree' => $duree,
            'jalon' => (bool) $this->input('jalon', false),
            'progression' => $this->input('progression', 0),
            'statut_execution' => $this->input('statut_execution', 'NON_DEMARREE'),
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('periode_type') && !$this->input('periode_ref')) {
                $validator->errors()->add('periode_ref', 'La reference de periode est obligatoire.');
            }

            $papElementId = $this->input('pap_element_id');
            if ($papElementId) {
                $element = \App\Models\PapElement::find($papElementId);
                if (!$element || !in_array($element->niveau, ['A', 'TACHE'], true)) {
                    $validator->errors()->add('pap_element_id', 'Le planning doit concerner une activite ou une tache.');
                }

                $user = $this->user();
                if ($user && !$user->hasGlobalAccess()) {
                    if ((int) $element?->responsable_structure_id !== (int) $user->structure_id) {
                        $validator->errors()->add('pap_element_id', 'Element hors perimetre structure.');
                    }
                }

                $dateDebut = $this->input('date_debut');
                if ($dateDebut && $element?->anneePap?->annee) {
                    try {
                        $year = (int) (new \DateTime($dateDebut))->format('Y');
                        if ($year !== (int) $element->anneePap->annee) {
                            $validator->errors()->add('date_debut', 'La date doit appartenir a l annee PAP.');
                        }
                    } catch (\Exception $e) {
                        $validator->errors()->add('date_debut', 'Date invalide.');
                    }
                }

                $exists = \App\Models\Planning::query()
                    ->where('pap_element_id', $papElementId)
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('pap_element_id', 'Un planning existe deja pour cet element.');
                }
            }
        });
    }
}
