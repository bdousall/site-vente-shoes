<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Commande #') }}{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Informations de la commande -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Informations de la commande</h3>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Numéro de commande:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">#{{ $order->id }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Date:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $order->order_date->format('d/m/Y H:i') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Statut:</span>
                                    <span class="ml-2 px-2 py-1 text-xs font-medium rounded-full 
                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                        @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @elseif($order->status === 'shipping') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                        @elseif($order->status === 'delivered') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Méthode de paiement:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Adresse de livraison</h3>
                            <p class="text-gray-600 dark:text-gray-400">{{ $order->shipping_address }}</p>
                        </div>
                    </div>

                    <!-- Produits commandés -->
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Produits commandés</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Produit</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Prix unitaire</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Quantité</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($order->orderItems as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($item->product->image_url)
                                                        <img class="h-12 w-12 rounded object-cover mr-4" src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}">
                                                    @else
                                                        <div class="h-12 w-12 rounded bg-gray-200 dark:bg-gray-700 mr-4 flex items-center justify-center">
                                                            <span class="text-gray-500 dark:text-gray-400 text-xs">Aucune image</span>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $item->product->name }}</div>
                                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst($item->product->gender) }} - Taille {{ $item->product->size }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                {{ number_format($item->unit_price, 2) }} €
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                {{ $item->quantity }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ number_format($item->unit_price * $item->quantity, 2) }} €
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-semibold text-gray-900 dark:text-gray-100">Total</span>
                            <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($order->total_price, 2) }} €</span>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="mt-8 flex justify-between items-center">
                        <a href="{{ route('orders.index') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                            ← Retour à mes commandes
                        </a>
                        <div class="space-x-4">
                            @if($order->status === 'pending')
                                <form method="POST" action="{{ route('orders.update', $order) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="canceled">
                                    <input type="hidden" name="total_price" value="{{ $order->total_price }}">
                                    <input type="hidden" name="payment_method" value="{{ $order->payment_method }}">
                                    <input type="hidden" name="shipping_address" value="{{ $order->shipping_address }}">
                                    <input type="hidden" name="order_date" value="{{ $order->order_date }}">
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir annuler cette commande ?')">
                                        Annuler la commande
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('catalogue') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Continuer les achats
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
