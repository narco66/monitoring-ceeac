<?php

namespace App\Providers;

use App\Models\AnneePap;
use App\Models\BudgetLigne;
use App\Models\Document;
use App\Models\Indicateur;
use App\Models\JournalAudit;
use App\Models\PapElement;
use App\Models\Planning;
use App\Models\Risque;
use App\Models\Structure;
use App\Models\Mitigation;
use App\Policies\AnneePapPolicy;
use App\Policies\BudgetLignePolicy;
use App\Policies\DocumentPolicy;
use App\Policies\IndicateurPolicy;
use App\Policies\JournalAuditPolicy;
use App\Policies\PapElementPolicy;
use App\Policies\PlanningPolicy;
use App\Policies\RisquePolicy;
use App\Policies\StructurePolicy;
use App\Policies\MitigationPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        AnneePap::class => AnneePapPolicy::class,
        BudgetLigne::class => BudgetLignePolicy::class,
        Document::class => DocumentPolicy::class,
        Indicateur::class => IndicateurPolicy::class,
        JournalAudit::class => JournalAuditPolicy::class,
        Mitigation::class => MitigationPolicy::class,
        PapElement::class => PapElementPolicy::class,
        Planning::class => PlanningPolicy::class,
        Risque::class => RisquePolicy::class,
        Structure::class => StructurePolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
