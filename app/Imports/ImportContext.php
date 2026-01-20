<?php

namespace App\Imports;

use App\Models\AnneePap;
use App\Models\Indicateur;
use App\Models\PapElement;
use App\Models\Risque;

class ImportContext
{
    public ?AnneePap $anneePap = null;
    public array $errors = [];
    public array $counts = [
        'elements' => 0,
        'indicateurs' => 0,
        'indicateur_valeurs' => 0,
        'budgets' => 0,
        'executions' => 0,
        'risques' => 0,
        'mitigations' => 0,
        'hypotheses' => 0,
        'plannings' => 0,
        'dependances' => 0,
        'ged_ignored' => 0,
    ];
    public array $elementsByCode = [];
    public array $indicateursByKey = [];
    public array $risquesByKey = [];

    public function __construct(int $anneePapId)
    {
        $this->anneePap = AnneePap::find($anneePapId);
        if (!$this->anneePap) {
            $this->errors[] = 'Annee PAP invalide.';
        }
    }

    public function addError(string $message): void
    {
        $this->errors[] = $message;
    }

    public function inc(string $key): void
    {
        if (!array_key_exists($key, $this->counts)) {
            $this->counts[$key] = 0;
        }
        $this->counts[$key]++;
    }

    public function elementByCode(string $code): ?PapElement
    {
        if (!$this->anneePap) {
            return null;
        }

        if (isset($this->elementsByCode[$code])) {
            return $this->elementsByCode[$code];
        }

        $element = PapElement::where('annee_pap_id', $this->anneePap->id)
            ->where('code', $code)
            ->first();

        if ($element) {
            $this->elementsByCode[$code] = $element;
        }

        return $element;
    }

    public function indicateurKey(?string $code, string $elementCode, string $libelle): string
    {
        if ($code) {
            return 'code:' . strtoupper($code);
        }

        return 'el:' . strtoupper($elementCode) . '|lib:' . strtoupper($libelle);
    }

    public function indicateurByKey(?string $code, string $elementCode, string $libelle): ?Indicateur
    {
        $key = $this->indicateurKey($code, $elementCode, $libelle);
        if (isset($this->indicateursByKey[$key])) {
            return $this->indicateursByKey[$key];
        }

        $query = Indicateur::query()->with('papElement');
        if ($code) {
            $query->where('code', $code);
        } else {
            $query->where('libelle', $libelle);
        }
        $query->whereHas('papElement', function ($q) use ($elementCode) {
            $q->where('code', $elementCode);
        });

        $indicateur = $query->first();
        if ($indicateur) {
            $this->indicateursByKey[$key] = $indicateur;
        }

        return $indicateur;
    }

    public function risqueKey(string $elementCode, string $libelle): string
    {
        return 'el:' . strtoupper($elementCode) . '|lib:' . strtoupper($libelle);
    }

    public function risqueByKey(string $elementCode, string $libelle): ?Risque
    {
        $key = $this->risqueKey($elementCode, $libelle);
        if (isset($this->risquesByKey[$key])) {
            return $this->risquesByKey[$key];
        }

        $risque = Risque::query()
            ->where('libelle', $libelle)
            ->whereHas('papElement', function ($q) use ($elementCode) {
                $q->where('code', $elementCode);
            })
            ->first();

        if ($risque) {
            $this->risquesByKey[$key] = $risque;
        }

        return $risque;
    }
}
