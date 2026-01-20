<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnneePapRequest extends FormRequest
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
            'annee' => ['required', 'integer', 'min:2000', 'max:2100', 'unique:annee_paps,annee'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'statut' => ['nullable', 'in:OUVERTE,CLOTUREE,ARCHIVEE'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $annee = (int) $this->input('annee');
            $dateDebut = $this->input('date_debut');
            $dateFin = $this->input('date_fin');

            foreach (['date_debut' => $dateDebut, 'date_fin' => $dateFin] as $field => $value) {
                if (!$value) {
                    continue;
                }
                try {
                    $year = (int) (new \DateTime($value))->format('Y');
                    if ($annee && $year !== $annee) {
                        $validator->errors()->add($field, 'La date doit appartenir a l annee PAP.');
                    }
                } catch (\Exception $e) {
                    $validator->errors()->add($field, 'Date invalide.');
                }
            }
        });
    }
}
