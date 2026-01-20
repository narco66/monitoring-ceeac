<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRisqueRequest extends FormRequest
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
            'categorie' => ['required', 'in:INSTITUTIONNEL,FINANCIER,OPERATIONNEL,TECHNIQUE,EXOGENE'],
            'probabilite' => ['required', 'in:FAIBLE,MOYENNE,ELEVEE'],
            'impact' => ['required', 'in:FAIBLE,MOYEN,ELEVE'],
            'criticite' => ['nullable', 'in:FAIBLE,MOYENNE,CRITIQUE'],
            'etat' => ['nullable', 'in:OUVERT,SOUS_CONTROLE,CRITIQUE,CLOTURE'],
        ];
    }

    public function prepareForValidation(): void
    {
        $prob = $this->input('probabilite');
        $impact = $this->input('impact');
        $criticite = 'FAIBLE';

        $score = 0;
        if ($prob === 'MOYENNE') {
            $score += 1;
        } elseif ($prob === 'ELEVEE') {
            $score += 2;
        }
        if ($impact === 'MOYEN') {
            $score += 1;
        } elseif ($impact === 'ELEVE') {
            $score += 2;
        }

        if ($score >= 3) {
            $criticite = 'CRITIQUE';
        } elseif ($score === 2) {
            $criticite = 'MOYENNE';
        }

        $this->merge([
            'criticite' => $this->input('criticite', $criticite),
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $papElementId = $this->input('pap_element_id');
            if (!$papElementId) {
                return;
            }

            $element = \App\Models\PapElement::find($papElementId);
            if (!$element || !in_array($element->niveau, ['AXE', 'P', 'SP', 'A'], true)) {
                $validator->errors()->add('pap_element_id', 'Le risque doit etre rattache a un niveau AXE/P/SP/A.');
            }

            $risque = $this->route('risque');
            if ($risque && $papElementId && (int) $risque->pap_element_id !== (int) $papElementId) {
                $validator->errors()->add('pap_element_id', 'Modification de l element PAP interdite.');
            }
        });
    }
}
