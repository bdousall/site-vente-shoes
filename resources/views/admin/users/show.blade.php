<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Détails de l\'Utilisateur') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Informations personnelles</h3>
                            <div class="space-y-4">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Nom complet:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $user->name }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Email:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $user->email }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Rôle:</span>
                                    <span class="ml-2 px-2 py-1 text-xs font-medium rounded-full 
                                        @if($user->role === 'super_admin') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                        @elseif($user->role === 'admin') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                        @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Téléphone:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $user->phone ?? 'Non renseigné' }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Adresse:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $user->address ?? 'Non renseignée' }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Date d'inscription:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $user->created_at->format('d/m/Y à H:i') }}</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Statistiques</h3>
                            <div class="space-y-4">
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $user->orders->count() }}</div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Commandes totales</div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ number_format($user->orders->sum('total_price'), 2) }} €</div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">Total des achats</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($user->orders->count() > 0)
                        <div class="mt-8">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Historique des commandes</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">N° Commande</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                        @foreach($user->orders->take(5) as $order)
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    #{{ $order->id }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $order->order_date->format('d/m/Y') }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ number_format($order->total_price, 2) }} €
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                        @if($order->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                        @elseif($order->status === 'confirmed') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                        @elseif($order->status === 'shipping') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                                        @elseif($order->status === 'delivered') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                                        @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                                        {{ ucfirst($order->status) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="mt-8 flex justify-end space-x-4">
                        <a href="{{ route('admin.users') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Retour à la liste
                        </a>
                        <a href="{{ route('users.edit', $user) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
