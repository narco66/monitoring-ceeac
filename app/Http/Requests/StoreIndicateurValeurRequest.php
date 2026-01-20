<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIndicateurValeurRequest extends FormRequest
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
            'indicateur_id' => ['required', 'exists:indicateurs,id'],
            'type_valeur' => ['required', 'in:BASELINE_N_1,CIBLE_N,REALISATION'],
            'periode_type' => ['nullable', 'in:MOIS,TRIMESTRE,ANNEE'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
            'valeur' => ['required', 'string', 'max:255'],
            'valeur_numerique' => ['nullable', 'numeric'],
            'commentaire' => ['nullable', 'string'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'periode_ref' => $this->input('periode_ref') ?: null,
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $type = $this->input('type_valeur');
            $indicateurId = $this->input('indicateur_id');
            $periodeRef = $this->input('periode_ref');
            $periodeType = $this->input('periode_type');

            $routeIndicateurId = $this->route('indicateur')?->id;
            if ($routeIndicateurId && $indicateurId && (int) $routeIndicateurId !== (int) $indicateurId) {
                $validator->errors()->add('indicateur_id', 'Indicateur incoherent avec la route.');
                return;
            }

            if ($type === 'REALISATION') {
                $baseline = \App\Models\IndicateurValeur::query()
                    ->where('indicateur_id', $indicateurId)
                    ->where('type_valeur', 'BASELINE_N_1')
                    ->exists();

                if (!$baseline) {
                    $validator->errors()->add('type_valeur', 'Baseline N-1 obligatoire avant toute realisation.');
                }

                if (!$periodeRef) {
                    $validator->errors()->add('periode_ref', 'La periode est obligatoire pour une realisation.');
                }

                if (!$this->input('periode_type')) {
                    $validator->errors()->add('periode_type', 'Le type de periode est obligatoire pour une realisation.');
                }
            }

            if ($periodeRef && !$periodeType) {
                $validator->errors()->add('periode_type', 'Le type de periode est obligatoire si une periode est renseignee.');
            }

            if ($type !== 'REALISATION') {
                if ($periodeRef) {
                    $validator->errors()->add('periode_ref', 'La periode est reservee aux realisations.');
                }
                if ($periodeType) {
                    $validator->errors()->add('periode_type', 'Le type de periode est reserve aux realisations.');
                }
            }

            if ($type === 'BASELINE_N_1') {
                $valeur = strtoupper(trim((string) $this->input('valeur')));
                $commentaire = $this->input('commentaire');
                if ($valeur === 'ND' && !$commentaire) {
                    $validator->errors()->add('commentaire', 'Justification requise lorsque la baseline est ND.');
                }
            }

            $exists = \App\Models\IndicateurValeur::query()
                ->where('indicateur_id', $indicateurId)
                ->where('type_valeur', $type)
                ->when($type === 'REALISATION', function ($query) use ($periodeRef) {
                    $query->where('periode_ref', $periodeRef);
                }, function ($query) {
                    $query->whereNull('periode_ref');
                })
                ->exists();

            if ($exists) {
                $validator->errors()->add('periode_ref', 'Valeur deja existante pour ce type et cette periode.');
            }
        });
    }
}
