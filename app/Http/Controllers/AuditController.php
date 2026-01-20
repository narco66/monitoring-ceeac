<?php

namespace App\Http\Controllers;

use App\Models\JournalAudit;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:audit.view');
    }

    public function index(): View
    {
        $audits = JournalAudit::query()
            ->with('user')
            ->orderByDesc('id')
            ->paginate(25);

        return view('audit.index', compact('audits'));
    }
}
