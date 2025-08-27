<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $product->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Image du produit -->
                        <div>
                            @if($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-lg">
                            @else
                                <div class="w-full h-96 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-500 dark:text-gray-400 text-lg">Aucune image</span>
                                </div>
                            @endif
                        </div>

                        <!-- Informations du produit -->
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-4">{{ $product->name }}</h1>
                            
                            <div class="space-y-4 mb-6">
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Catégorie:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $product->category->name }}</span>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Genre:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ ucfirst($product->gender) }}</span>
                                </div>
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Taille:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $product->size }}</span>
                                </div>
                                
                                @if($product->brand)
                                    <div>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Marque:</span>
                                        <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $product->brand }}</span>
                                    </div>
                                @endif
                                
                                <div>
                                    <span class="text-sm text-gray-600 dark:text-gray-400">Stock:</span>
                                    <span class="ml-2 text-gray-900 dark:text-gray-100">{{ $product->stock }} disponible(s)</span>
                                </div>
                            </div>

                            @if($product->description)
                                <div class="mb-6">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">Description</h3>
                                    <p class="text-gray-600 dark:text-gray-400">{{ $product->description }}</p>
                                </div>
                            @endif

                            <div class="mb-6">
                                <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ number_format($product->price, 2) }} €</span>
                            </div>

                            @if($product->stock > 0)
                                <form method="POST" action="{{ route('cart.add') }}" class="space-y-4">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    
                                    <div>
                                        <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Quantité</label>
                                        <select name="quantity" id="quantity" class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300">
                                            @for($i = 1; $i <= min(10, $product->stock); $i++)
                                                <option value="{{ $i }}">{{ $i }}</option>
                                            @endfor
                                        </select>
                                    </div>

                                    <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg">
                                        Ajouter au panier
                                    </button>
                                </form>
                            @else
                                <div class="text-red-500 text-center py-4 bg-red-50 dark:bg-red-900/20 rounded-lg">
                                    <p class="font-semibold">Rupture de stock</p>
                                    <p class="text-sm">Ce produit n'est actuellement pas disponible</p>
                                </div>
                            @endif

                            <div class="mt-6">
                                <a href="{{ route('catalogue') }}" class="text-blue-600 dark:text-blue-400 hover:underline">
                                    ← Retour au catalogue
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
