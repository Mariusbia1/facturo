<?php

namespace App\Http\Controllers;

use App\Actions\RefreshUsdExchangeRateAction;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\CompanySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private RefreshUsdExchangeRateAction $refreshUsdExchangeRate) {}

    public function index(Request $request): View
    {
        $settings = CompanySetting::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['company_name' => $request->user()->name, 'email' => $request->user()->email],
        );

        $rateIsCurrent = $this->refreshUsdExchangeRate->handle($settings);
        $settings->refresh();

        return view('settings.index', compact('settings', 'rateIsCurrent'));
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        CompanySetting::query()->updateOrCreate(
            ['user_id' => $request->user()->id],
            $request->validated(),
        );

        return back()->with('success', 'Paramètres mis à jour avec succès.');
    }

    public function refreshExchangeRate(Request $request): RedirectResponse
    {
        $settings = CompanySetting::query()->firstOrCreate(
            ['user_id' => $request->user()->id],
            ['company_name' => $request->user()->name, 'email' => $request->user()->email],
        );

        if (! $this->refreshUsdExchangeRate->handle($settings, forceRefresh: true)) {
            return back()->with('error', 'La BCEAO est momentanément indisponible. Le dernier taux enregistré reste utilisé.');
        }

        return back()->with('success', 'Le taux USD a été actualisé depuis la BCEAO.');
    }
}
