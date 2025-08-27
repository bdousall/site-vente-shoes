<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
	public function show()
	{
		$user = Auth::user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);
		return view('cart.show', compact('cart'));
	}

	public function add(Request $request)
	{
		$validated = $request->validate([
			'product_id' => 'required|exists:products,id',
			'quantity' => 'required|integer|min:1',
		]);

		$user = Auth::user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);

		$item = CartItem::firstOrNew([
			'cart_id' => $cart->id,
			'product_id' => $validated['product_id'],
		]);
		$item->quantity = ($item->exists ? $item->quantity : 0) + $validated['quantity'];
		$item->save();

		return redirect()->route('cart.show')->with('success', 'Produit ajouté au panier');
	}

	public function remove(Request $request)
	{
		$validated = $request->validate([
			'product_id' => 'required|exists:products,id',
		]);

		$user = Auth::user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);

		CartItem::where('cart_id', $cart->id)
			->where('product_id', $validated['product_id'])
			->delete();

		return redirect()->route('cart.show')->with('success', 'Produit retiré du panier');
	}

	public function update(Request $request)
	{
		$validated = $request->validate([
			'product_id' => 'required|exists:products,id',
			'quantity' => 'required|integer|min:1',
		]);

		$user = Auth::user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);

		CartItem::where('cart_id', $cart->id)
			->where('product_id', $validated['product_id'])
			->update(['quantity' => $validated['quantity']]);

		return redirect()->route('cart.show')->with('success', 'Quantité mise à jour');
	}
}


