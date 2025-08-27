<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Modifier le Produit</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Modifiez les informations du produit</p>
            </div>
            <x-admin.button variant="outline" href="{{ route('admin.products') }}">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour aux produits
            </x-admin.button>
        </div>
    </x-slot>

    <div class="space-y-6">
        <x-admin.card title="Informations du produit" subtitle="Modifiez les informations de base du produit">
            <form method="POST" action="{{ route('admin.products.update', $product->id) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-admin.form-input 
                        name="name" 
                        label="Nom du produit" 
                        placeholder="Ex: Nike Air Max 270"
                        value="{{ $product->name }}"
                        required 
                    />

                    <x-admin.form-input 
                        name="category_id" 
                        label="Catégorie" 
                        type="select"
                        required
                    >
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </x-admin.form-input>

                    <x-admin.form-input 
                        name="price" 
                        label="Prix (€)" 
                        type="number"
                        placeholder="0.00"
                        step="0.01"
                        min="0"
                        value="{{ $product->price }}"
                        required 
                    />

                    <x-admin.form-input 
                        name="stock" 
                        label="Stock" 
                        type="number"
                        placeholder="0"
                        min="0"
                        value="{{ $product->stock }}"
                        required 
                    />

                    <x-admin.form-input 
                        name="gender" 
                        label="Genre" 
                        type="select"
                        required
                    >
                        <option value="">Sélectionner un genre</option>
                        <option value="homme" {{ old('gender', $product->gender) == 'homme' ? 'selected' : '' }}>Homme</option>
                        <option value="femme" {{ old('gender', $product->gender) == 'femme' ? 'selected' : '' }}>Femme</option>
                        <option value="enfant" {{ old('gender', $product->gender) == 'enfant' ? 'selected' : '' }}>Enfant</option>
                    </x-admin.form-input>

                    <x-admin.form-input 
                        name="size" 
                        label="Taille" 
                        placeholder="Ex: 42, 43, 44"
                        value="{{ $product->size }}"
                        required 
                    />

                    <x-admin.form-input 
                        name="brand" 
                        label="Marque" 
                        placeholder="Ex: Nike, Adidas, Puma"
                        value="{{ $product->brand }}"
                    />

                    <x-admin.form-input 
                        name="image" 
                        label="Image du produit" 
                        type="file"
                        accept="image/*"
                        help="Formats acceptés: JPG, PNG, GIF. Taille max: 2MB"
                    />
                </div>

                @if($product->image_url)
                    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Image actuelle</label>
                        <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" class="h-32 w-32 object-cover rounded-lg shadow-sm">
                    </div>
                @endif

                <x-admin.form-input 
                    name="description" 
                    label="Description" 
                    type="textarea"
                    placeholder="Décrivez votre produit..."
                    rows="4"
                >{{ $product->description }}</x-admin.form-input>

                <div class="flex justify-end space-x-4 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <x-admin.button variant="outline" href="{{ route('admin.products') }}">
                        Annuler
                    </x-admin.button>
                    <x-admin.button variant="primary" type="submit">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Mettre à jour
                    </x-admin.button>
                </div>
            </form>
        </x-admin.card>
    </div>
</x-admin-layout>
