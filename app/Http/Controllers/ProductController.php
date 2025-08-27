<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
	public function index(Request $request)
	{
		$query = Product::with('category');
		
		// Filtres
		if ($request->filled('category')) {
			$query->where('category_id', $request->category);
		}
		if ($request->filled('gender')) {
			$query->where('gender', $request->gender);
		}
		if ($request->filled('size')) {
			$query->where('size', $request->size);
		}
		
		$products = $query->latest()->paginate(12);
		$categories = Category::all();
		$sizes = Product::distinct()->pluck('size')->sort();
		
		return view('catalogue-modern', compact('products', 'categories', 'sizes'));
	}

	public function create()
	{
		$categories = Category::all();
		return view('admin.products.create', compact('categories'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'description' => 'nullable|string',
			'price' => 'required|numeric|min:0',
			'stock' => 'required|integer|min:0',
			'size' => 'required|string|max:50',
			'gender' => 'required|in:homme,femme,enfant',
			'brand' => 'nullable|string|max:255',
			'category_id' => 'required|exists:categories,id',
			'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
		]);

		// Gestion de l'upload d'image
		if ($request->hasFile('image')) {
			$imagePath = $request->file('image')->store('products', 'public');
			$validated['image_url'] = $imagePath;
		}

		$product = Product::create($validated);
		return redirect()->route('admin.products')->with('success', 'Produit créé avec succès');
	}

	public function show(Product $product)
	{
		return view('products.show', compact('product'));
	}

	public function edit(Product $product)
	{
		$categories = Category::all();
		return view('admin.products.edit', compact('product', 'categories'));
	}

	public function update(Request $request, Product $product)
	{
		$validated = $request->validate([
			'name' => 'required|string|max:255',
			'description' => 'nullable|string',
			'price' => 'required|numeric|min:0',
			'stock' => 'required|integer|min:0',
			'size' => 'string|max:50',
			'gender' => 'required|in:homme,femme,enfant',
			'brand' => 'nullable|string|max:255',
			'category_id' => 'required|exists:categories,id',
			'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
		]);

		// Gestion de l'upload d'image
		if ($request->hasFile('image')) {
			// Supprimer l'ancienne image si elle existe
			if ($product->image_url && Storage::disk('public')->exists($product->image_url)) {
				Storage::disk('public')->delete($product->image_url);
			}
			
			$imagePath = $request->file('image')->store('products', 'public');
			$validated['image_url'] = $imagePath;
		}

		$product->update($validated);
		return redirect()->route('admin.products')->with('success', 'Produit mis à jour avec succès');
	}

	public function destroy(Product $product)
	{
		$product->delete();
		return redirect()->route('admin.products')->with('success', 'Produit supprimé avec succès');
	}
}


