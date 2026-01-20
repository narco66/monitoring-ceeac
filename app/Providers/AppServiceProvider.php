<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\AnneePap;
use App\Models\Structure;
use App\Models\PapElement;
use App\Models\Indicateur;
use App\Models\IndicateurValeur;
use App\Models\BudgetLigne;
use App\Models\ExecutionBudgetaire;
use App\Models\Risque;
use App\Models\Hypothese;
use App\Models\Mitigation;
use App\Models\Document;
use App\Models\DocumentLien;
use App\Models\Planning;
use App\Models\DependanceTache;
use App\Models\JournalAudit;
use App\Observers\AuditObserver;
use App\Observers\WorkflowVersionObserver;
use App\Policies\AnneePapPolicy;
use App\Policies\StructurePolicy;
use App\Policies\PapElementPolicy;
use App\Policies\IndicateurPolicy;
use App\Policies\BudgetLignePolicy;
use App\Policies\RisquePolicy;
use App\Policies\HypothesePolicy;
use App\Policies\MitigationPolicy;
use App\Policies\DocumentPolicy;
use App\Policies\PlanningPolicy;
use App\Policies\JournalAuditPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(function ($user) {
            if ($user->hasRole('Admin') || $user->hasRole('DSI')) {
                return true;
            }

            return null;
        });

        Gate::policy(AnneePap::class, AnneePapPolicy::class);
        Gate::policy(Structure::class, StructurePolicy::class);
        Gate::policy(PapElement::class, PapElementPolicy::class);
        Gate::policy(Indicateur::class, IndicateurPolicy::class);
        Gate::policy(BudgetLigne::class, BudgetLignePolicy::class);
        Gate::policy(Risque::class, RisquePolicy::class);
        Gate::policy(Hypothese::class, HypothesePolicy::class);
        Gate::policy(Mitigation::class, MitigationPolicy::class);
        Gate::policy(Document::class, DocumentPolicy::class);
        Gate::policy(Planning::class, PlanningPolicy::class);
        Gate::policy(JournalAudit::class, JournalAuditPolicy::class);

        AnneePap::observe(AuditObserver::class);
        Structure::observe(AuditObserver::class);
        PapElement::observe(AuditObserver::class);
        PapElement::observe(WorkflowVersionObserver::class);
        Indicateur::observe(AuditObserver::class);
        Indicateur::observe(WorkflowVersionObserver::class);
        IndicateurValeur::observe(AuditObserver::class);
        IndicateurValeur::observe(WorkflowVersionObserver::class);
        BudgetLigne::observe(AuditObserver::class);
        BudgetLigne::observe(WorkflowVersionObserver::class);
        ExecutionBudgetaire::observe(AuditObserver::class);
        Risque::observe(AuditObserver::class);
        Hypothese::observe(AuditObserver::class);
        Hypothese::observe(WorkflowVersionObserver::class);
        Mitigation::observe(AuditObserver::class);
        Document::observe(AuditObserver::class);
        Document::observe(WorkflowVersionObserver::class);
        DocumentLien::observe(AuditObserver::class);
        Planning::observe(AuditObserver::class);
        DependanceTache::observe(AuditObserver::class);
    }
}
