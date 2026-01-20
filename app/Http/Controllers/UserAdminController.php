<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Structure;
use Illuminate\View\View;

class UserAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:admin.users.view');
    }

    public function index(): View
    {
        $users = User::query()
            ->with('roles', 'structure')
            ->orderBy('name')
            ->paginate(20);

        $structures = Structure::query()->orderBy('nom')->get();

        return view('admin.users.index', compact('users', 'structures'));
    }
}
