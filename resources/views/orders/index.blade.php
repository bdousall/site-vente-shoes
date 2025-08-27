<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Mes Commandes') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($orders as $order)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                                Commande #{{ $order->id }}
                                            </h3>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ $order->order_date->format('d/m/Y à H:i') }}
                                            </p>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-lg font-bold text-blue-600 dark:text-blue-400">
                                                {{ number_format($order->total_price, 2) }} €
                                            </div>
                                            <span class="px-2 py-1 text-xs font-medium rounded-full 
                                                @if($order->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                @elseif($order->status === 'shipping') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                @elseif($order->status === 'delivered') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Produits commandés :</h4>
                                        <div class="space-y-2">
                                            @foreach($order->orderItems as $item)
                                                <div class="flex justify-between items-center text-sm">
                                                    <div class="flex items-center space-x-3">
                                                        @if($item->product->image_url)
                                                            <img class="h-8 w-8 rounded object-cover" src="{{ asset('storage/' . $item->product->image_url) }}" alt="{{ $item->product->name }}">
                                                        @else
                                                            <div class="h-8 w-8 rounded bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                                                <span class="text-gray-500 dark:text-gray-400 text-xs">Aucune image</span>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $item->product->name }}</div>
                                                            <div class="text-gray-500 dark:text-gray-400">{{ ucfirst($item->product->gender) }} - Taille {{ $item->product->size }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="text-gray-900 dark:text-gray-100">{{ $item->quantity }} x {{ number_format($item->unit_price, 2) }} €</div>
                                                        <div class="font-medium text-gray-900 dark:text-gray-100">{{ number_format($item->unit_price * $item->quantity, 2) }} €</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4">
                                        <div class="flex justify-between items-center">
                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                <div>Méthode de paiement : {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</div>
                                                <div>Adresse : {{ Str::limit($order->shipping_address, 50) }}</div>
                                            </div>
                                            <a href="{{ route('orders.show', $order) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                                Voir les détails
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="text-gray-500 dark:text-gray-400 text-lg mb-4">Vous n'avez pas encore de commandes</div>
                            <a href="{{ route('catalogue') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Découvrir nos produits
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
