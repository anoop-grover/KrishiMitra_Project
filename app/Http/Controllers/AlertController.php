<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAlertRequest;
use App\Models\Alert;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AlertController extends Controller
{
    public function index(): View { return view('alerts.index', ['alerts' => Alert::latest()->paginate(10)]); }

    public function store(StoreAlertRequest $request): RedirectResponse
    {
        Alert::create($request->validated() + ['user_id' => auth()->id()]);
        return back()->with('success', 'Alert created.');
    }

    public function markRead(Alert $alert): RedirectResponse
    {
        $alert->update(['is_read' => true]);
        return back()->with('success', 'Alert marked as read.');
    }
}
