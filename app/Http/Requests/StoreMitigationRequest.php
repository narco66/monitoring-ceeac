<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMitigationRequest extends FormRequest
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
            'risque_id' => ['required', 'exists:risques,id'],
            'mesure' => ['required', 'string'],
            'mesure_hash' => ['nullable', 'string', 'size:64'],
            'responsable_structure_id' => ['required', 'exists:structures,id'],
            'date_echeance' => ['nullable', 'date'],
            'etat' => ['nullable', 'in:PLANIFIEE,EN_COURS,REALISEE'],
        ];
    }

    public function prepareForValidation(): void
    {
        $mesure = (string) $this->input('mesure', '');
        if ($mesure !== '') {
            $this->merge([
                'mesure_hash' => hash('sha256', mb_strtolower(trim($mesure))),
            ]);
        }
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $routeRisque = $this->route('risque');
            $payloadRisqueId = $this->input('risque_id');
            if ($routeRisque && $payloadRisqueId && (int) $routeRisque->id !== (int) $payloadRisqueId) {
                $validator->errors()->add('risque_id', 'Risque incoherent avec la route.');
                return;
            }

            $mesureHash = $this->input('mesure_hash');
            if ($payloadRisqueId && $mesureHash) {
                $exists = \App\Models\Mitigation::query()
                    ->where('risque_id', $payloadRisqueId)
                    ->where('mesure_hash', $mesureHash)
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('mesure', 'Une mitigation identique existe deja pour ce risque.');
                    return;
                }
            }

            $user = $this->user();
            if ($user && !$user->hasGlobalAccess()) {
                if ((int) $this->input('responsable_structure_id') !== (int) $user->structure_id) {
                    $validator->errors()->add('responsable_structure_id', 'Responsable hors perimetre structure.');
                }
            }

            if ($routeRisque && $routeRisque->papElement?->responsable_structure_id) {
                $structureId = (int) $routeRisque->papElement->responsable_structure_id;
                if ((int) $this->input('responsable_structure_id') !== $structureId) {
                    $validator->errors()->add('responsable_structure_id', 'Responsable non conforme a la structure du risque.');
                }
            }
        });
    }
}
