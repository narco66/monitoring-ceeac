<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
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
            'fichier' => [
                'nullable',
                'file',
                'max:10240',
                'mimes:pdf,xlsx,xls,csv,doc,docx,ppt,pptx,txt,jpg,jpeg,png',
                'mimetypes:application/pdf,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-powerpoint,application/vnd.openxmlformats-officedocument.presentationml.presentation,text/plain,image/jpeg,image/png',
            ],
            'type_document' => ['required', 'string', 'max:50'],
            'pap_element_id' => ['nullable', 'exists:pap_elements,id'],
            'indicateur_id' => ['nullable', 'exists:indicateurs,id'],
            'periode_ref' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $papElementId = $this->input('pap_element_id');
            $indicateurId = $this->input('indicateur_id');
            $hasFile = $this->hasFile('fichier');
            $isUpdate = $this->route('document') !== null;

            if (!$papElementId && !$indicateurId) {
                $validator->errors()->add('pap_element_id', 'Un element PAP ou un indicateur est requis.');
            }

            if ($papElementId && $indicateurId) {
                $validator->errors()->add('pap_element_id', 'Selectionnez soit un element PAP soit un indicateur, pas les deux.');
                return;
            }

            if ($indicateurId && !$this->input('periode_ref')) {
                $validator->errors()->add('periode_ref', 'La periode est obligatoire pour un indicateur.');
            }

            $currentDocumentId = $this->route('document')?->id;

            if ($papElementId) {
                $element = \App\Models\PapElement::find($papElementId);
                if (!$element || !in_array($element->niveau, ['A', 'TACHE'], true)) {
                    $validator->errors()->add('pap_element_id', 'Le document doit concerner une activite ou une tache.');
                }

                $periodeRef = $this->input('periode_ref');
                if ($periodeRef && $element?->anneePap?->annee) {
                    try {
                        $year = (int) substr((string) $periodeRef, 0, 4);
                        if ($year && $year !== (int) $element->anneePap->annee) {
                            $validator->errors()->add('periode_ref', 'La periode doit correspondre a l annee PAP.');
                        }
                    } catch (\Exception $e) {
                        $validator->errors()->add('periode_ref', 'Periode invalide.');
                    }
                }

                $exists = \App\Models\DocumentLien::query()
                    ->when($currentDocumentId, function ($query) use ($currentDocumentId) {
                        $query->where('document_id', '!=', $currentDocumentId);
                    })
                    ->where('pap_element_id', $papElementId)
                    ->when(
                        $this->input('periode_ref'),
                        fn ($query) => $query->where('periode_ref', $this->input('periode_ref')),
                        fn ($query) => $query->whereNull('periode_ref')
                    )
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('periode_ref', 'Un justificatif existe deja pour cette periode.');
                }
            }

            if ($indicateurId && $this->input('periode_ref')) {
                $indicateur = \App\Models\Indicateur::find($indicateurId);
                if (!$indicateur) {
                    $validator->errors()->add('indicateur_id', 'Indicateur invalide.');
                }

                $exists = \App\Models\DocumentLien::query()
                    ->when($currentDocumentId, function ($query) use ($currentDocumentId) {
                        $query->where('document_id', '!=', $currentDocumentId);
                    })
                    ->where('indicateur_id', $indicateurId)
                    ->where('periode_ref', $this->input('periode_ref'))
                    ->exists();
                if ($exists) {
                    $validator->errors()->add('periode_ref', 'Un justificatif existe deja pour cette periode.');
                }
            }

            $user = $this->user();
            if ($user && !$user->hasGlobalAccess()) {
                if ($papElementId && isset($element) && (int) $element->responsable_structure_id !== (int) $user->structure_id) {
                    $validator->errors()->add('pap_element_id', 'Element PAP hors perimetre structure.');
                }
                if ($indicateurId && isset($indicateur) && (int) $indicateur->responsable_structure_id !== (int) $user->structure_id) {
                    $validator->errors()->add('indicateur_id', 'Indicateur hors perimetre structure.');
                }
            }

            if (!$isUpdate && !$hasFile) {
                $validator->errors()->add('fichier', 'Un fichier est requis pour le depot.');
            }
        });
    }
}
