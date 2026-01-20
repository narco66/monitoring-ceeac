<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreExecutionBudgetaireRequest extends FormRequest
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
            'budget_ligne_id' => ['required', 'exists:budget_lignes,id'],
            'type' => ['required', 'in:PREVISION,ENGAGEMENT,DECAISSEMENT'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
            'montant' => ['required', 'numeric', 'min:0'],
            'reference_piece' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $budgetId = $this->route('budgetLigne')?->id;
            $payloadBudgetId = (int) $this->input('budget_ligne_id');
            if ($budgetId && $payloadBudgetId && (int) $budgetId !== (int) $payloadBudgetId) {
                $validator->errors()->add('budget_ligne_id', 'Budget incoherent avec la route.');
            }

            if ($this->input('type') === 'DECAISSEMENT' && !$this->input('reference_piece')) {
                $validator->errors()->add('reference_piece', 'Reference de piece obligatoire pour un decaissement.');
            }

            if ($this->input('periode_ref') && !$this->input('type')) {
                $validator->errors()->add('type', 'Type obligatoire si une periode est renseignee.');
            }

            if ($this->input('type') === 'DECAISSEMENT') {
                $budgetLigne = $this->route('budgetLigne');
                if ($budgetLigne) {
                    $totalDecaissements = $budgetLigne->executions()
                        ->where('type', 'DECAISSEMENT')
                        ->sum('montant');
                    $nouveauMontant = (float) $this->input('montant', 0);
                    if (($totalDecaissements + $nouveauMontant) > (float) $budgetLigne->budget_total) {
                        $validator->errors()->add('montant', 'Decaissement superieur au budget total.');
                    }
                }
            }
        });
    }
}
