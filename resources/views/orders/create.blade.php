<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Finaliser la commande') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Résumé de la commande -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Résumé de votre commande</h3>
                        
                        @if($cart->cartItems->count() > 0)
                            <div class="space-y-4">
                                @foreach($cart->cartItems as $item)
                                    <div class="flex justify-between items-center border-b border-gray-200 dark:border-gray-700 pb-4">
                                        <div class="flex items-center space-x-4">
                                            @if($item->product->image_url)
                                                <img class="h-12 w-12 rounded object-cover" src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}">
                                            @else
                                                <div class="h-12 w-12 rounded bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                    <span class="text-gray-500 dark:text-gray-400 text-xs">Aucune image</span>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $item->product->name }}</div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ ucfirst($item->product->gender) }} - Taille {{ $item->product->size }}</div>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm text-gray-900 dark:text-gray-100">{{ $item->quantity }} x {{ number_format($item->product->price, 2) }} €</div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ number_format($item->product->price * $item->quantity, 2) }} €</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                                <div class="flex justify-between text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    <span>Total</span>
                                    <span>{{ number_format($cart->cartItems->sum(function($item) { return $item->product->price * $item->quantity; }), 2) }} €</span>
                                </div>
                            </div>
                        @else
                            <div class="text-center text-gray-500 dark:text-gray-400 py-8">
                                Votre panier est vide
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Formulaire de commande -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Informations de livraison</h3>
                        
                        @if($cart->cartItems->count() > 0)
                            <form method="POST" action="{{ route('orders.store') }}">
                                @csrf
                                
                                <div class="space-y-4">
                                    <div>
                                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Adresse de livraison</label>
                                        <textarea name="shipping_address" id="shipping_address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required>{{ auth()->user()->address }}</textarea>
                                    </div>

                                    <div>
                                        <label for="payment_method" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Méthode de paiement</label>
                                        <select name="payment_method" id="payment_method" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" required>
                                            <option value="">Sélectionner une méthode</option>
                                            <option value="carte_credit">Carte de crédit</option>
                                            <option value="paypal">PayPal</option>
                                            <option value="virement">Virement bancaire</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="order_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes de commande (optionnel)</label>
                                        <textarea name="order_notes" id="order_notes" rows="2" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300" placeholder="Instructions spéciales, commentaires..."></textarea>
                                    </div>

                                    <div class="flex items-center justify-between pt-4">
                                        <a href="{{ route('cart.show') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                            ← Retour au panier
                                        </a>
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                            Confirmer la commande
                                        </button>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="text-center text-gray-500 dark:text-gray-400 py-8">
                                <p class="mb-4">Votre panier est vide</p>
                                <a href="{{ route('catalogue') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Découvrir nos produits
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
