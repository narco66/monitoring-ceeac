<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDependanceTacheRequest extends FormRequest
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
            'source_tache_id' => ['required', 'exists:pap_elements,id'],
            'cible_tache_id' => ['required', 'exists:pap_elements,id', 'different:source_tache_id'],
            'type' => ['required', 'in:FS,SS,FF,SF'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $sourceId = $this->input('source_tache_id');
            $cibleId = $this->input('cible_tache_id');

            if (!$sourceId || !$cibleId) {
                return;
            }

            $source = \App\Models\PapElement::find($sourceId);
            $cible = \App\Models\PapElement::find($cibleId);

            if (!$source || !$cible || $source->niveau !== 'TACHE' || $cible->niveau !== 'TACHE') {
                $validator->errors()->add('source_tache_id', 'Seules des taches peuvent etre liees.');
                return;
            }

            if ((int) $source->annee_pap_id !== (int) $cible->annee_pap_id) {
                $validator->errors()->add('cible_tache_id', 'Les taches doivent appartenir a la meme annee PAP.');
                return;
            }

            $current = $cible->id;
            $seen = [];
            while ($current && !in_array($current, $seen, true)) {
                if ((int) $current === (int) $source->id) {
                    $validator->errors()->add('cible_tache_id', 'Cycle detecte dans les dependances.');
                    return;
                }
                $seen[] = $current;
                $current = \App\Models\DependanceTache::query()
                    ->where('source_tache_id', $current)
                    ->value('cible_tache_id');
            }

            $user = $this->user();
            if ($user && !$user->hasGlobalAccess()) {
                if ((int) $source->responsable_structure_id !== (int) $user->structure_id
                    || (int) $cible->responsable_structure_id !== (int) $user->structure_id) {
                    $validator->errors()->add('source_tache_id', 'Taches hors perimetre structure.');
                }
            }

            $type = $this->input('type');
            if ($type) {
                $exists = \App\Models\DependanceTache::query()
                    ->where('source_tache_id', $sourceId)
                    ->where('cible_tache_id', $cibleId)
                    ->where('type', $type)
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('type', 'Dependance deja existante.');
                }
            }
        });
    }
}
