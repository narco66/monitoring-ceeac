<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:admin.settings.view');
    }

    public function index(): View
    {
        return view('admin.settings.index', [
            'appName' => config('app.name'),
            'appEnv' => config('app.env'),
            'appUrl' => config('app.url'),
            'timezone' => config('app.timezone'),
            'locale' => config('app.locale'),
        ]);
    }
}
