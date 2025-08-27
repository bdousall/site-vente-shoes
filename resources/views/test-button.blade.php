<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Test Bouton</title>
    <link rel="stylesheet" href="{{ asset('build/assets/app-0662ecbc.css') }}">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Test d'affichage du bouton</h1>
        
        <div class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-semibold mb-4">Informations utilisateur</h2>
            <p><strong>Nom:</strong> {{ auth()->user()->name }}</p>
            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            <p><strong>Rôle:</strong> {{ auth()->user()->role }}</p>
            <p><strong>ID:</strong> {{ auth()->user()->id }}</p>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow mt-6">
            <h2 class="text-xl font-semibold mb-4">Test du bouton "Ajouter un produit"</h2>
            <a href="{{ route('admin.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white text-center py-3 px-4 rounded-lg inline-block">
                Ajouter un produit
            </a>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow mt-6">
            <h2 class="text-xl font-semibold mb-4">Test du bouton "Ajouter une catégorie"</h2>
            <a href="{{ route('admin.categories.create') }}" class="bg-green-500 hover:bg-green-700 text-white text-center py-3 px-4 rounded-lg inline-block">
                Ajouter une catégorie
            </a>
        </div>
        
        <div class="bg-white p-6 rounded-lg shadow mt-6">
            <h2 class="text-xl font-semibold mb-4">Test du bouton "Gérer les commandes"</h2>
            <a href="{{ route('admin.orders') }}" class="bg-yellow-500 hover:bg-yellow-700 text-white text-center py-3 px-4 rounded-lg inline-block">
                Gérer les commandes
            </a>
        </div>
        
        @if(auth()->user()->role === 'super_admin')
        <div class="bg-white p-6 rounded-lg shadow mt-6">
            <h2 class="text-xl font-semibold mb-4">Test du bouton "Ajouter un utilisateur" (Super Admin)</h2>
            <a href="{{ route('users.create') }}" class="bg-purple-500 hover:bg-purple-700 text-white text-center py-3 px-4 rounded-lg inline-block">
                Ajouter un utilisateur
            </a>
        </div>
        @endif
        
        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:underline">← Retour au dashboard</a>
        </div>
    </div>
</body>
</html>


