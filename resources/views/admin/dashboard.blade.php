<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Tableau de bord</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Vue d'ensemble de votre boutique</p>
            </div>
            <div class="flex space-x-3">
                <x-admin.button variant="outline" href="{{ route('admin.products.create') }}">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
    </svg>
    Ajouter un produit
</x-admin.button>
<x-admin.button variant="primary" href="{{ route('catalogue') }}">
    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m6 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
    </svg>
    Voir le site
</x-admin.button>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
            <!-- Statistiques -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <x-admin.card variant="elevated">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                        </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Produits</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_products'] }}</div>
                    </div>
                </div>
            </x-admin.card>

            <x-admin.card variant="elevated">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Catégories</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_categories'] }}</div>
                    </div>
                </div>
            </x-admin.card>

            <x-admin.card variant="elevated">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Commandes</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_orders'] }}</div>
                    </div>
                </div>
            </x-admin.card>

            <x-admin.card variant="elevated">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                        </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Utilisateurs</div>
                        <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['total_users'] }}</div>
                    </div>
                </div>
            </x-admin.card>
            </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Commandes récentes -->
            <x-admin.card title="Commandes récentes" subtitle="Les dernières commandes de votre boutique">
                        <div class="space-y-4">
                    @forelse($stats['recent_orders'] as $order)
                        <div class="flex justify-between items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">#{{ $order->id }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $order->user->name }}</div>
                                    </div>
                                    <div class="text-right">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($order->total_price, 2) }} €</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $order->status }}</div>
                                    </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                            <p>Aucune commande récente</p>
                        </div>
                    @endforelse
                </div>
                                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <x-admin.button variant="outline" href="{{ route('admin.orders') }}" class="w-full">
                                Voir toutes les commandes
                            </x-admin.button>
                        </div>
            </x-admin.card>

                <!-- Produits en rupture de stock -->
            <x-admin.card title="Produits en rupture de stock" subtitle="Produits nécessitant une attention">
                        <div class="space-y-4">
                    @forelse($stats['low_stock_products'] as $product)
                        <div class="flex justify-between items-center p-4 bg-red-50 dark:bg-red-900/20 rounded-lg border border-red-200 dark:border-red-800">
                                    <div>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $product->name }}</div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $product->category->name }}</div>
                                    </div>
                                    <div class="text-right">
                                <div class="text-sm font-semibold text-red-600 dark:text-red-400">{{ $product->stock }} en stock</div>
                                </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p>Tous les produits sont en stock</p>
                        </div>
                    @endforelse
                </div>
                                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <x-admin.button variant="outline" href="{{ route('admin.products') }}" class="w-full">
                                Gérer les produits
                            </x-admin.button>
                        </div>
            </x-admin.card>
            </div>

            <!-- Actions rapides -->
        <x-admin.card title="Actions rapides" subtitle="Accédez rapidement aux fonctionnalités principales">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <x-admin.button variant="success" href="{{ route('admin.products.create') }}" class="w-full">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Ajouter un produit
                </x-admin.button>
                
                <x-admin.button variant="primary" href="{{ route('admin.categories.create') }}" class="w-full">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Ajouter une catégorie
                </x-admin.button>
                
                <x-admin.button variant="warning" href="{{ route('admin.orders') }}" class="w-full">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                            Gérer les commandes
                </x-admin.button>
                
                        @if(auth()->user()->role === 'super_admin')
                    <x-admin.button variant="danger" href="{{ route('users.create') }}" class="w-full">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                                Ajouter un utilisateur
                    </x-admin.button>
                        @endif
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
