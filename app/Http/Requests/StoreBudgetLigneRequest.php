<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBudgetLigneRequest extends FormRequest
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
            'budget_ceeac' => ['required', 'numeric', 'min:0'],
            'budget_partenaires' => ['required', 'numeric', 'min:0'],
            'budget_total' => ['nullable', 'numeric', 'min:0'],
            'devise' => ['nullable', 'string', 'max:10'],
            'annee' => ['nullable', 'integer', 'min:2000', 'max:2100'],
        ];
    }

    public function prepareForValidation(): void
    {
        $ceeac = (float) $this->input('budget_ceeac', 0);
        $partenaires = (float) $this->input('budget_partenaires', 0);

        $this->merge([
            'budget_total' => $ceeac + $partenaires,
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
            if (!$element || $element->niveau !== 'A') {
                $validator->errors()->add('pap_element_id', 'Le budget doit etre rattache a une activite.');
            }

            $exists = \App\Models\BudgetLigne::query()
                ->where('pap_element_id', $papElementId)
                ->exists();
            if ($exists) {
                $validator->errors()->add('pap_element_id', 'Un budget existe deja pour cette activite.');
            }

            $annee = $this->input('annee');
            if ($annee && $element?->anneePap?->annee && (int) $annee !== (int) $element->anneePap->annee) {
                $validator->errors()->add('annee', 'L annee budgetaire doit correspondre a l annee PAP.');
            }
        });
    }
}
