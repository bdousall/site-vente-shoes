<x-app-layout>
    <x-slot name="header">
        <div class="text-center relative overflow-hidden">
            <!-- Particules flottantes en arrière-plan -->
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="floating-particles">
                    <div class="particle" style="--delay: 0s; --x: 10%; --y: 20%"></div>
                    <div class="particle" style="--delay: 2s; --x: 80%; --y: 60%"></div>
                    <div class="particle" style="--delay: 4s; --x: 50%; --y: 80%"></div>
                    <div class="particle" style="--delay: 6s; --x: 20%; --y: 40%"></div>
                    <div class="particle" style="--delay: 8s; --x: 90%; --y: 30%"></div>
                </div>
            </div>
            
            <h1 class="text-4xl md:text-6xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent mb-4 animate-title">
                Catalogue de Chaussures
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto animate-subtitle">
                Découvrez notre collection exclusive de chaussures pour tous les styles et toutes les occasions
            </p>
            
            <!-- Ligne décorative animée -->
            <div class="mt-6 flex justify-center">
                <div class="w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 rounded-full animate-pulse"></div>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-900 dark:via-gray-800 dark:to-slate-900 relative overflow-hidden">
        <!-- Effet de parallaxe en arrière-plan -->
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="parallax-bg">
                <div class="floating-shape shape-1"></div>
                <div class="floating-shape shape-2"></div>
                <div class="floating-shape shape-3"></div>
                <div class="floating-shape shape-4"></div>
            </div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
            
            <!-- Hero Section avec Carrousel de Produits -->
            <div class="mb-16">
                <div class="hero-carousel bg-white/80 dark:bg-gray-800/80 backdrop-blur-xl rounded-3xl border border-white/20 dark:border-gray-700/50 shadow-2xl p-8 relative overflow-hidden">
                    <!-- Effet de brillance -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full animate-shine"></div>
                    
                    <div class="relative z-10">
                        <!-- Titre et Description -->
                        <div class="text-center mb-8">
                            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                                Découvrez Notre Collection
                            </h2>
                            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
                                Les dernières tendances en chaussures avec des animations fluides
                            </p>
                        </div>
                        
                        <!-- Carrousel de Produits -->
                        <div class="carousel-container relative overflow-hidden rounded-2xl">
                            <div class="carousel-track flex transition-transform duration-1000 ease-in-out" id="carouselTrack">
                                @foreach($products->take(8) as $product)
                                    <div class="carousel-slide flex-shrink-0 w-full md:w-1/2 lg:w-1/3 xl:w-1/4 px-4">
                                        <div class="product-preview-card bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm rounded-2xl border border-gray-200/50 dark:border-gray-600/50 overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 group">
                                            
                                            <!-- Image du Produit -->
                                            <div class="relative overflow-hidden h-48">
                                                @if($product->image_url)
                                                    <img src="{{ asset('storage/' . $product->image_url) }}" 
                                                         alt="{{ $product->name }}" 
                                                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                                @else
                                                    <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-600 dark:to-gray-700 flex items-center justify-center">
                                                        <div class="text-center">
                                                            <svg class="w-12 h-12 text-gray-400 dark:text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                            </svg>
                                                            <span class="text-gray-500 dark:text-gray-400 text-xs">Aucune image</span>
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <!-- Badge Stock -->
                                                @if($product->stock > 0)
                                                    <div class="absolute top-2 right-2">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 shadow-lg">
                                                            <span class="w-2 h-2 bg-green-400 rounded-full mr-1 animate-pulse"></span>
                                                            Stock
                                                        </span>
                                                    </div>
                                                @else
                                                    <div class="absolute top-2 right-2">
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 shadow-lg">
                                                            <span class="w-2 h-2 bg-red-400 rounded-full mr-1 animate-pulse"></span>
                                                            Rupture
                                                        </span>
                                                    </div>
                                                @endif
                                            </div>
                                            
                                            <!-- Informations du Produit -->
                                            <div class="p-4">
                                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-1 truncate group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                                    {{ $product->name }}
                                                </h3>
                                                <p class="text-lg font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
                                                    {{ number_format($product->price, 2) }} €
                                                </p>
                                                <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                                    <span>{{ ucfirst($product->gender) }}</span>
                                                    <span>T{{ $product->size }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Boutons de Navigation -->
                            <button class="carousel-btn carousel-prev absolute left-2 top-1/2 transform -translate-y-1/2 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/50 dark:border-gray-600/50 rounded-full p-2 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 z-20" onclick="moveCarousel(-1)">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            
                            <button class="carousel-btn carousel-next absolute right-2 top-1/2 transform -translate-y-1/2 bg-white/90 dark:bg-gray-800/90 backdrop-blur-sm border border-gray-200/50 dark:border-gray-600/50 rounded-full p-2 shadow-lg hover:shadow-xl transition-all duration-300 hover:scale-110 z-20" onclick="moveCarousel(1)">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                            
                            <!-- Indicateurs de Position -->
                            <div class="carousel-indicators absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20">
                                @for($i = 0; $i < min(4, ceil($products->count() / 4)); $i++)
                                    <button class="carousel-indicator w-2 h-2 rounded-full bg-gray-300 dark:bg-gray-600 transition-all duration-300 hover:bg-blue-500 dark:hover:bg-blue-400" onclick="goToSlide({{ $i }})"></button>
                                @endfor
                            </div>
                        </div>
                        
                        <!-- Call to Action -->
                        <div class="text-center mt-8">
                            <a href="#products" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-semibold rounded-xl transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl relative overflow-hidden group">
                                <!-- Effet de brillance -->
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                                <span class="relative flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                    <span>Voir Tous les Produits</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filtres Modernes avec Animations -->
            <div class="mb-16">
                <div class="filters-card bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm rounded-3xl border border-gray-200/50 dark:border-gray-700/50 shadow-xl transform hover:scale-[1.02] transition-all duration-500">
                    <div class="p-8">
                        <div class="text-center mb-8">
                            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-3 flex items-center justify-center">
                                <span class="mr-3">🔍</span>
                                Filtres de Recherche
                            </h2>
                            <p class="text-gray-600 dark:text-gray-300 text-lg">
                                Trouvez le style parfait en quelques clics
                            </p>
                        </div>
                        
                        <form method="GET" action="{{ route('catalogue') }}" class="space-y-8">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <!-- Catégorie -->
                                <div class="filter-group">
                                    <label for="category" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                        📂 Catégorie
                                    </label>
                                    <div class="relative group">
                                        <select name="category" id="category" 
                                                class="w-full px-4 py-4 bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 focus:border-blue-500 dark:focus:border-blue-400 focus:ring-2 focus:ring-blue-500/20 transition-all duration-300 appearance-none cursor-pointer group-hover:border-blue-400 transform group-hover:scale-105">
                                            <option value="">Toutes les catégories</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Genre -->
                                <div class="filter-group">
                                    <label for="gender" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                        👤 Genre
                                    </label>
                                    <div class="relative group">
                                        <select name="gender" id="gender" 
                                                class="w-full px-4 py-4 bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 focus:border-purple-500 dark:focus:border-purple-400 focus:ring-2 focus:ring-purple-500/20 transition-all duration-300 appearance-none cursor-pointer group-hover:border-purple-400 transform group-hover:scale-105">
                                            <option value="">Tous les genres</option>
                                            <option value="homme" {{ request('gender') == 'homme' ? 'selected' : '' }}>Homme</option>
                                            <option value="femme" {{ request('gender') == 'femme' ? 'selected' : '' }}>Femme</option>
                                            <option value="enfant" {{ request('gender') == 'enfant' ? 'selected' : '' }}>Enfant</option>
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-purple-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Taille -->
                                <div class="filter-group">
                                    <label for="size" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                        📏 Taille
                                    </label>
                                    <div class="relative group">
                                        <select name="size" id="size" 
                                                class="w-full px-4 py-4 bg-white dark:bg-gray-700 border-2 border-gray-200 dark:border-gray-600 rounded-xl text-gray-900 dark:text-gray-100 focus:border-pink-500 dark:focus:border-pink-400 focus:ring-2 focus:ring-pink-500/20 transition-all duration-300 appearance-none cursor-pointer group-hover:border-pink-400 transform group-hover:scale-105">
                                            <option value="">Toutes les tailles</option>
                                            @foreach($sizes as $size)
                                                <option value="{{ $size }}" {{ request('size') == $size ? 'selected' : '' }}>{{ $size }}</option>
                                            @endforeach
                                        </select>
                                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                            <svg class="w-5 h-5 text-gray-400 group-hover:text-pink-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bouton Filtrer -->
                                <div class="flex items-end">
                                    <button type="submit" 
                                            class="filter-btn w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 px-6 rounded-xl transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 relative overflow-hidden group">
                                        <!-- Effet de brillance sur le bouton -->
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                                        <span class="relative flex items-center justify-center space-x-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                            <span>Filtrer</span>
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Statistiques avec Animations -->
            <div class="mb-12">
                <div class="text-center">
                    <div class="inline-flex items-center px-6 py-3 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-full border border-gray-200/50 dark:border-gray-700/50 shadow-lg">
                        <span class="text-gray-600 dark:text-gray-300">
                            <span class="font-semibold text-blue-600 dark:text-blue-400">{{ $products->total() }}</span> produits trouvés
                            @if(request('category') || request('gender') || request('size'))
                                <span class="text-sm text-gray-500 ml-2">• Filtres actifs</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Grille de Produits Ultra-Moderne -->
            <div id="products" class="products-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $product)
                    <div class="product-card group bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm rounded-3xl border border-gray-200/50 dark:border-gray-700/50 overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-700 transform hover:-translate-y-4 hover:scale-105 relative">
                        
                        <!-- Effet de brillance sur la card -->
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/5 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 pointer-events-none"></div>
                        
                        <!-- Image du Produit avec Animations -->
                        <div class="relative overflow-hidden">
                            @if($product->image_url)
                                <img src="{{ asset('storage/' . $product->image_url) }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600 flex items-center justify-center">
                                    <div class="text-center">
                                        <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span class="text-gray-500 dark:text-gray-400 text-sm">Aucune image</span>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Badge Stock avec Animation -->
                            @if($product->stock > 0)
                                <div class="absolute top-4 right-4 animate-bounce">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 shadow-lg">
                                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></span>
                                        En stock
                                    </span>
                                </div>
                            @else
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 shadow-lg">
                                        <span class="w-2 h-2 bg-red-400 rounded-full mr-2 animate-pulse"></span>
                                        Rupture
                                    </span>
                                </div>
                            @endif

                            <!-- Badge Catégorie avec Animation -->
                            <div class="absolute top-4 left-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 shadow-lg transform group-hover:scale-110 transition-transform duration-300">
                                    {{ $product->category->name }}
                                </span>
                            </div>
                        </div>

                        <!-- Contenu du Produit avec Animations -->
                        <div class="p-6 relative z-10">
                            <!-- Nom et Marque -->
                            <div class="mb-4">
                                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                    {{ $product->name }}
                                </h3>
                                @if($product->brand)
                                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">
                                        {{ $product->brand }}
                                    </p>
                                @endif
                            </div>

                            <!-- Détails avec Icônes Animées -->
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300 group-hover:text-purple-600 dark:group-hover:text-purple-400 transition-colors duration-300">
                                    <svg class="w-4 h-4 mr-2 text-purple-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    {{ ucfirst($product->gender) }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300 group-hover:text-pink-600 dark:group-hover:text-pink-400 transition-colors duration-300">
                                    <svg class="w-4 h-4 mr-2 text-pink-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    Taille {{ $product->size }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600 dark:text-gray-300 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors duration-300">
                                    <svg class="w-4 h-4 mr-2 text-blue-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    Stock: {{ $product->stock }}
                                </div>
                            </div>

                            <!-- Prix avec Animation -->
                            <div class="mb-6">
                                <p class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent group-hover:scale-110 transition-transform duration-300">
                                    {{ number_format($product->price, 2) }} €
                                </p>
                            </div>

                            <!-- Actions avec Animations -->
                            @if($product->stock > 0)
                                <div class="space-y-3">
                                    <a href="{{ route('products.show', $product) }}" 
                                       class="block w-full bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white text-center py-3 px-4 rounded-xl font-semibold transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl relative overflow-hidden group">
                                        <!-- Effet de brillance -->
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                                        <span class="relative flex items-center justify-center space-x-2">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                            <span>Voir détails</span>
                                        </span>
                                    </a>
                                    
                                    <form method="POST" action="{{ route('cart.add') }}" class="w-full">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" 
                                                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-3 px-4 rounded-xl font-semibold transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 relative overflow-hidden group">
                                            <!-- Effet de brillance -->
                                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                                            <span class="relative flex items-center justify-center space-x-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m6 0V9a2 2 0 00-2-2H9a2 2 0 00-2 2v4.01"></path>
                                                </svg>
                                                <span>Ajouter au panier</span>
                                            </span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-6">
                                    <div class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 animate-pulse">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Rupture de stock
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Moderne avec Animations -->
            @if($products->hasPages())
                <div class="mt-16">
                    <div class="pagination-card bg-white/70 dark:bg-gray-800/70 backdrop-blur-sm rounded-2xl border border-gray-200/50 dark:border-gray-700/50 p-6 shadow-xl">
                        <div class="flex justify-center">
                            {{ $products->links() }}
                        </div>
                    </div>
                </div>
            @endif

            <!-- Call to Action Magique -->
            <div class="mt-20 text-center">
                <div class="cta-card bg-gradient-to-r from-blue-600 to-purple-600 rounded-3xl p-12 text-white relative overflow-hidden">
                    <!-- Effet de particules en arrière-plan -->
                    <div class="absolute inset-0 overflow-hidden">
                        <div class="cta-particles">
                            <div class="cta-particle" style="--delay: 0s"></div>
                            <div class="cta-particle" style="--delay: 2s"></div>
                            <div class="cta-particle" style="--delay: 4s"></div>
                        </div>
                    </div>
                    
                    <div class="relative z-10">
                        <h3 class="text-3xl md:text-4xl font-bold mb-6">🎯 Pas trouvé ce que vous cherchez ?</h3>
                        <p class="text-blue-100 mb-8 text-lg max-w-2xl mx-auto">
                            Notre équipe est là pour vous aider à trouver le style parfait
                        </p>
                        <a href="#" class="inline-flex items-center px-8 py-4 bg-white text-blue-600 font-semibold rounded-xl hover:bg-gray-100 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl relative overflow-hidden group">
                            <!-- Effet de brillance -->
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-blue-50 to-transparent -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                            <span class="relative flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                                <span>Nous contacter</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Styles et Animations Magiques -->
    <style>
        /* Animations d'apparition */
        .animate-title {
            animation: slideInDown 1s ease-out;
        }
        
        .animate-subtitle {
            animation: slideInUp 1s ease-out 0.3s both;
        }
        
        /* Particules flottantes */
        .floating-particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: linear-gradient(45deg, #3b82f6, #8b5cf6);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
            animation-delay: var(--delay);
            left: var(--x);
            top: var(--y);
        }
        
        /* Formes flottantes en arrière-plan */
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.1), rgba(139, 92, 246, 0.1));
            animation: float 20s ease-in-out infinite;
        }
        
        .shape-1 {
            width: 200px;
            height: 200px;
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }
        
        .shape-2 {
            width: 150px;
            height: 150px;
            top: 60%;
            right: 10%;
            animation-delay: 5s;
        }
        
        .shape-3 {
            width: 100px;
            height: 100px;
            bottom: 20%;
            left: 20%;
            animation-delay: 10s;
        }
        
        .shape-4 {
            width: 120px;
            height: 120px;
            top: 30%;
            right: 30%;
            animation-delay: 15s;
        }
        
        /* Effet de brillance */
        .animate-shine {
            animation: shine 3s ease-in-out infinite;
        }
        
        /* Cards avec animations */
        .hero-carousel, .filters-card, .pagination-card, .cta-card {
            animation: fadeInUp 0.8s ease-out;
        }
        
        .filters-card {
            animation-delay: 0.2s;
        }
        
        .pagination-card {
            animation-delay: 0.4s;
        }
        
        .cta-card {
            animation-delay: 0.6s;
        }
        
        /* Carrousel Styles */
        .carousel-container {
            position: relative;
            height: auto;
            min-height: 300px;
        }
        
        .carousel-track {
            display: flex;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .carousel-slide {
            transition: all 0.3s ease;
        }
        
        .product-preview-card {
            height: 100%;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .product-preview-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        /* Boutons de Navigation du Carrousel */
        .carousel-btn {
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .carousel-container:hover .carousel-btn {
            opacity: 1;
        }
        
        .carousel-btn:hover {
            background: rgba(255, 255, 255, 0.95) !important;
            transform: translateY(-50%) scale(1.1) !important;
        }
        
        /* Indicateurs du Carrousel */
        .carousel-indicator {
            transition: all 0.3s ease;
        }
        
        .carousel-indicator.active {
            background: #3b82f6;
            transform: scale(1.2);
        }
        
        .carousel-indicator:hover {
            background: #3b82f6;
            transform: scale(1.1);
        }
        
        /* Responsive du Carrousel */
        @media (max-width: 768px) {
            .carousel-slide {
                width: 100% !important;
            }
            
            .carousel-btn {
                opacity: 1;
                padding: 0.5rem;
            }
            
            .carousel-btn svg {
                width: 1rem;
                height: 1rem;
            }
        }
        
        @media (max-width: 1024px) {
            .carousel-slide {
                width: 50% !important;
            }
        }
        
        /* Animation d'entrée pour les slides */
        .carousel-slide {
            animation: slideInUp 0.6s ease-out;
        }
        
        .carousel-slide:nth-child(1) { animation-delay: 0.1s; }
        .carousel-slide:nth-child(2) { animation-delay: 0.2s; }
        .carousel-slide:nth-child(3) { animation-delay: 0.3s; }
        .carousel-slide:nth-child(4) { animation-delay: 0.4s; }
        .carousel-slide:nth-child(5) { animation-delay: 0.5s; }
        .carousel-slide:nth-child(6) { animation-delay: 0.6s; }
        .carousel-slide:nth-child(7) { animation-delay: 0.7s; }
        .carousel-slide:nth-child(8) { animation-delay: 0.8s; }
        
        /* Groupes de filtres */
        .filter-group {
            animation: fadeInUp 0.6s ease-out;
        }
        
        .filter-group:nth-child(1) { animation-delay: 0.3s; }
        .filter-group:nth-child(2) { animation-delay: 0.4s; }
        .filter-group:nth-child(3) { animation-delay: 0.5s; }
        .filter-group:nth-child(4) { animation-delay: 0.6s; }
        
        /* Bouton de filtre */
        .filter-btn {
            animation: pulse 2s infinite;
        }
        
        /* Statistiques */
        .stat-card {
            animation: fadeInUp 0.8s ease-out;
            text-align: center;
            padding: 1rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-card:nth-child(1) { animation-delay: 0.8s; }
        .stat-card:nth-child(2) { animation-delay: 1s; }
        .stat-card:nth-child(3) { animation-delay: 1.2s; }
        
        /* Grille de produits */
        .products-grid {
            animation: fadeInUp 0.8s ease-out;
        }
        
        /* Cards de produits */
        .product-card {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.6s ease-out forwards;
        }
        
        /* Délais d'animation pour chaque card */
        .product-card:nth-child(1) { animation-delay: 0.1s; }
        .product-card:nth-child(2) { animation-delay: 0.2s; }
        .product-card:nth-child(3) { animation-delay: 0.3s; }
        .product-card:nth-child(4) { animation-delay: 0.4s; }
        .product-card:nth-child(5) { animation-delay: 0.5s; }
        .product-card:nth-child(6) { animation-delay: 0.6s; }
        .product-card:nth-child(7) { animation-delay: 0.7s; }
        .product-card:nth-child(8) { animation-delay: 0.8s; }
        
        /* Particules CTA */
        .cta-particles {
            position: absolute;
            inset: 0;
            pointer-events: none;
        }
        
        .cta-particle {
            position: absolute;
            width: 6px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            animation: ctaFloat 8s ease-in-out infinite;
            animation-delay: var(--delay);
        }
        
        .cta-particle:nth-child(1) { left: 20%; top: 30%; }
        .cta-particle:nth-child(2) { left: 70%; top: 60%; }
        .cta-particle:nth-child(3) { left: 50%; top: 80%; }
        
        /* Keyframes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            33% {
                transform: translateY(-20px) rotate(120deg);
            }
            66% {
                transform: translateY(20px) rotate(240deg);
            }
        }
        
        @keyframes shine {
            0% {
                transform: translateX(-100%) skewX(-12deg);
            }
            100% {
                transform: translateX(200%) skewX(-12deg);
            }
        }
        
        @keyframes ctaFloat {
            0%, 100% {
                transform: translateY(0px) scale(1);
                opacity: 0.3;
            }
            50% {
                transform: translateY(-15px) scale(1.2);
                opacity: 0.8;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .floating-shape {
                display: none;
            }
            
            .particle {
                display: none;
            }
        }
    </style>

    <!-- Script pour le Carrousel Automatique et les Compteurs -->
    <script>
        // Variables du carrousel
        let currentSlide = 0;
        let slideInterval;
        const slideDuration = 4000; // 4 secondes entre chaque slide
        
        // Initialisation du carrousel
        function initCarousel() {
            const track = document.getElementById('carouselTrack');
            const slides = document.querySelectorAll('.carousel-slide');
            const indicators = document.querySelectorAll('.carousel-indicator');
            
            if (!track || slides.length === 0) return;
            
            // Calculer la largeur totale
            const slideWidth = slides[0].offsetWidth;
            const totalSlides = slides.length;
            
            // Démarrer le défilement automatique
            startAutoSlide();
            
            // Mettre à jour les indicateurs
            updateIndicators();
            
            // Ajouter les événements tactiles pour mobile
            addTouchEvents(track);
        }
        
        // Défilement automatique
        function startAutoSlide() {
            slideInterval = setInterval(() => {
                moveCarousel(1);
            }, slideDuration);
        }
        
        // Arrêter le défilement automatique
        function stopAutoSlide() {
            if (slideInterval) {
                clearInterval(slideInterval);
            }
        }
        
        // Déplacer le carrousel
        function moveCarousel(direction) {
            const track = document.getElementById('carouselTrack');
            const slides = document.querySelectorAll('.carousel-slide');
            
            if (!track || slides.length === 0) return;
            
            const slideWidth = slides[0].offsetWidth;
            const totalSlides = slides.length;
            
            currentSlide += direction;
            
            // Boucle infinie
            if (currentSlide >= totalSlides) currentSlide = 0;
            if (currentSlide < 0) currentSlide = totalSlides - 1;
            
            // Appliquer la transformation
            const translateX = -currentSlide * slideWidth;
            track.style.transform = `translateX(${translateX}px)`;
            
            // Mettre à jour les indicateurs
            updateIndicators();
            
            // Redémarrer le défilement automatique
            stopAutoSlide();
            startAutoSlide();
        }
        
        // Aller à un slide spécifique
        function goToSlide(slideIndex) {
            const track = document.getElementById('carouselTrack');
            const slides = document.querySelectorAll('.carousel-slide');
            
            if (!track || slides.length === 0) return;
            
            const slideWidth = slides[0].offsetWidth;
            currentSlide = slideIndex;
            
            // Appliquer la transformation
            const translateX = -currentSlide * slideWidth;
            track.style.transform = `translateX(${translateX}px)`;
            
            // Mettre à jour les indicateurs
            updateIndicators();
            
            // Redémarrer le défilement automatique
            stopAutoSlide();
            startAutoSlide();
        }
        
        // Mettre à jour les indicateurs
        function updateIndicators() {
            const indicators = document.querySelectorAll('.carousel-indicator');
            indicators.forEach((indicator, index) => {
                if (index === currentSlide) {
                    indicator.classList.add('active');
                } else {
                    indicator.classList.remove('active');
                }
            });
        }
        
        // Événements tactiles pour mobile
        function addTouchEvents(track) {
            let startX = 0;
            let endX = 0;
            
            track.addEventListener('touchstart', (e) => {
                startX = e.touches[0].clientX;
                stopAutoSlide();
            });
            
            track.addEventListener('touchend', (e) => {
                endX = e.changedTouches[0].clientX;
                const diffX = startX - endX;
                
                if (Math.abs(diffX) > 50) { // Seuil minimum pour le swipe
                    if (diffX > 0) {
                        moveCarousel(1); // Swipe gauche
                    } else {
                        moveCarousel(-1); // Swipe droite
                    }
                }
                
                startAutoSlide();
            });
        }
        
        // Animation des compteurs (gardé pour compatibilité)
        function animateCounters() {
            const counters = document.querySelectorAll('.counter');
            const speed = 200;
            
            counters.forEach(counter => {
                const target = parseInt(counter.getAttribute('data-target'));
                const increment = target / speed;
                let current = 0;
                
                const updateCounter = () => {
                    if (current < target) {
                        current += increment;
                        counter.textContent = Math.ceil(current);
                        setTimeout(updateCounter, 1);
                    } else {
                        counter.textContent = target;
                    }
                };
                
                updateCounter();
            });
        }
        
        // Animation au scroll
        function animateOnScroll() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                    }
                });
            });
            
            document.querySelectorAll('.product-card').forEach(card => {
                observer.observe(card);
            });
        }
        
        // Pause du carrousel au survol
        function addCarouselHoverEvents() {
            const container = document.querySelector('.carousel-container');
            if (container) {
                container.addEventListener('mouseenter', stopAutoSlide);
                container.addEventListener('mouseleave', startAutoSlide);
            }
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', () => {
            initCarousel();
            animateCounters();
            animateOnScroll();
            addCarouselHoverEvents();
            
            // Redimensionnement de la fenêtre
            window.addEventListener('resize', () => {
                // Recalculer la position du carrousel
                const track = document.getElementById('carouselTrack');
                if (track) {
                    const slides = document.querySelectorAll('.carousel-slide');
                    if (slides.length > 0) {
                        const slideWidth = slides[0].offsetWidth;
                        const translateX = -currentSlide * slideWidth;
                        track.style.transform = `translateX(${translateX}px)`;
                    }
                }
            });
        });
        
        // Pause du carrousel quand la page n'est pas visible
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoSlide();
            } else {
                startAutoSlide();
            }
        });
    </script>
</x-app-layout>
