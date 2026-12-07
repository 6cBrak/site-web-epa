<x-admin-layout title="Codes promo">
    <div class="flex justify-end mb-4">
        <a href="{{ route('admin.promo-codes.create') }}"
           class="inline-flex items-center px-4 py-2 bg-epa-red text-white text-sm font-medium rounded-md hover:opacity-90">
            + Nouveau code
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Partenaire</th>
                    <th class="px-4 py-3">Réduction</th>
                    <th class="px-4 py-3">Utilisations</th>
                    <th class="px-4 py-3">Validité</th>
                    <th class="px-4 py-3">Statut</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($promoCodes as $promoCode)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $promoCode->code }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $promoCode->partenaire->name }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $promoCode->discount_type === 'percent'
                                ? (float) $promoCode->discount_value.' %'
                                : number_format($promoCode->discount_value, 0, ',', ' ').' FCFA' }}
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $promoCode->candidatures_count }}{{ $promoCode->quota ? ' / '.$promoCode->quota : '' }}</td>
                        <td class="px-4 py-3 text-gray-600">
                            {{ $promoCode->valid_from?->format('d/m/Y') ?? '—' }} → {{ $promoCode->valid_until?->format('d/m/Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            @if ($promoCode->isUsable())
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-green-100 text-green-800">Utilisable</span>
                            @else
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs bg-gray-100 text-gray-600">Non utilisable</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.promo-codes.edit', $promoCode) }}" class="text-epa-blue hover:underline">Modifier</a>
                            <form method="POST" action="{{ route('admin.promo-codes.destroy', $promoCode) }}" class="inline"
                                  onsubmit="return confirm('Supprimer ce code ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-epa-red hover:underline">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun code promo pour l'instant.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-admin-layout>
