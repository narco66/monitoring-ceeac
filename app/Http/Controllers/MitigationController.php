<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMitigationRequest;
use App\Models\Mitigation;
use App\Models\Risque;
use Illuminate\Http\RedirectResponse;

class MitigationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreMitigationRequest $request, Risque $risque): RedirectResponse
    {
        $this->authorize('update', $risque);

        $data = $request->validated();
        $data['risque_id'] = $risque->id;

        Mitigation::create($data);

        return redirect()
            ->route('risques.show', $risque)
            ->with('status', 'Mitigation ajoutee.');
    }

    public function destroy(Risque $risque, Mitigation $mitigation): RedirectResponse
    {
        $this->authorize('update', $risque);

        if ($mitigation->risque_id !== $risque->id) {
            abort(404);
        }

        $mitigation->delete();

        return redirect()
            ->route('risques.show', $risque)
            ->with('status', 'Mitigation supprimee.');
    }
}
