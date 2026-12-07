<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partenaire;
use App\Models\PromoCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromoCodeController extends Controller
{
    public function index(): View
    {
        return view('admin.promo-codes.index', [
            'promoCodes' => PromoCode::with('partenaire')->withCount('candidatures')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.promo-codes.create', ['partenaires' => Partenaire::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        PromoCode::create($this->validated($request));

        return redirect()->route('admin.promo-codes.index')->with('status', 'Code promo créé.');
    }

    public function edit(PromoCode $promoCode): View
    {
        return view('admin.promo-codes.edit', [
            'promoCode' => $promoCode,
            'partenaires' => Partenaire::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, PromoCode $promoCode): RedirectResponse
    {
        $promoCode->update($this->validated($request, $promoCode));

        return redirect()->route('admin.promo-codes.index')->with('status', 'Code promo mis à jour.');
    }

    public function destroy(PromoCode $promoCode): RedirectResponse
    {
        // Supprimer un code déjà utilisé ferait perdre sa trace sur les candidatures.
        if ($promoCode->candidatures()->exists()) {
            return back()->withErrors(['code' => 'Ce code a déjà été utilisé : désactivez-le plutôt que de le supprimer.']);
        }

        $promoCode->delete();

        return redirect()->route('admin.promo-codes.index')->with('status', 'Code promo supprimé.');
    }

    private function validated(Request $request, ?PromoCode $promoCode = null): array
    {
        $request->merge(['code' => Str::upper((string) $request->input('code'))]);

        $data = $request->validate([
            'partenaire_id' => ['required', 'exists:partenaires,id'],
            'code' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('promo_codes')->ignore($promoCode)],
            'discount_type' => ['required', 'in:percent,amount'],
            'discount_value' => ['required', 'numeric', 'gt:0', $request->input('discount_type') === 'percent' ? 'max:100' : 'max:99999999'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'valid_from' => ['nullable', 'date'],
            'valid_until' => ['nullable', 'date', ...($request->filled('valid_from') ? ['after_or_equal:valid_from'] : [])],
        ]);

        $data['active'] = $request->boolean('active');

        return $data;
    }
}
