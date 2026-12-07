@php $promoCode ??= null; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="code" value="Code (lettres, chiffres, tirets)" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full uppercase"
                       value="{{ old('code', $promoCode?->code) }}" required autofocus />
    </div>

    <div>
        <x-input-label for="partenaire_id" value="Partenaire" />
        <select id="partenaire_id" name="partenaire_id" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-epa-red focus:ring-epa-red">
            <option value="">— Choisir —</option>
            @foreach ($partenaires as $partenaire)
                <option value="{{ $partenaire->id }}" @selected((string) old('partenaire_id', $promoCode?->partenaire_id) === (string) $partenaire->id)>{{ $partenaire->name }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <x-input-label for="discount_type" value="Type de réduction" />
        <select id="discount_type" name="discount_type" required
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-epa-red focus:ring-epa-red">
            <option value="percent" @selected(old('discount_type', $promoCode?->discount_type) === 'percent')>Pourcentage (%)</option>
            <option value="amount" @selected(old('discount_type', $promoCode?->discount_type) === 'amount')>Montant (FCFA)</option>
        </select>
    </div>

    <div>
        <x-input-label for="discount_value" value="Valeur de la réduction" />
        <x-text-input id="discount_value" name="discount_value" type="number" step="0.01" min="0" class="mt-1 block w-full"
                       value="{{ old('discount_value', $promoCode ? (float) $promoCode->discount_value : null) }}" required />
    </div>

    <div>
        <x-input-label for="valid_from" value="Valable à partir du (optionnel)" />
        <x-text-input id="valid_from" name="valid_from" type="date" class="mt-1 block w-full"
                       value="{{ old('valid_from', $promoCode?->valid_from?->toDateString()) }}" />
    </div>

    <div>
        <x-input-label for="valid_until" value="Jusqu'au inclus (optionnel)" />
        <x-text-input id="valid_until" name="valid_until" type="date" class="mt-1 block w-full"
                       value="{{ old('valid_until', $promoCode?->valid_until?->toDateString()) }}" />
    </div>

    <div>
        <x-input-label for="quota" value="Nombre maximum d'utilisations (vide = illimité)" />
        <x-text-input id="quota" name="quota" type="number" min="1" class="mt-1 block w-full"
                       value="{{ old('quota', $promoCode?->quota) }}" />
    </div>

    <div class="flex items-center gap-2">
        <input id="active" name="active" type="checkbox" value="1"
               class="rounded border-gray-300 text-epa-red focus:ring-epa-red"
               {{ old('active', $promoCode?->active ?? true) ? 'checked' : '' }}>
        <x-input-label for="active" value="Code actif" />
    </div>
</div>
