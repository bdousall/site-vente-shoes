<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;

class OrderController extends Controller
{
	public function index()
	{
		$orders = Order::with('user', 'orderItems.product')->latest()->paginate(15);
		return view('admin.orders.index', compact('orders'));
	}

	public function create()
	{
		$user = auth()->user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);
		return view('orders.create', compact('cart'));
	}

	public function store(Request $request)
	{
		$validated = $request->validate([
			'shipping_address' => 'required|string|max:255',
			'payment_method' => 'required|string|max:255',
		]);

		$user = auth()->user();
		$cart = Cart::firstOrCreate(['user_id' => $user->id]);
		
		if ($cart->cartItems->isEmpty()) {
			return redirect()->route('cart.show')->with('error', 'Votre panier est vide');
		}

		$totalPrice = $cart->cartItems->sum(function($item) {
			return $item->product->price * $item->quantity;
		});

		$order = Order::create([
			'user_id' => $user->id,
			'status' => 'pending',
			'total_price' => $totalPrice,
			'payment_method' => $validated['payment_method'],
			'shipping_address' => $validated['shipping_address'],
			'order_date' => now(),
		]);

		// Créer les order items
		foreach ($cart->cartItems as $item) {
			$order->orderItems()->create([
				'product_id' => $item->product_id,
				'quantity' => $item->quantity,
				'unit_price' => $item->product->price,
			]);
		}

		// Vider le panier
		$cart->cartItems()->delete();

		return redirect()->route('orders.show', $order)->with('success', 'Commande créée avec succès');
	}

	public function show(Order $order)
	{
		return view('orders.show', compact('order'));
	}

	public function edit(Order $order)
	{
		return response()->json($order);
	}

	public function update(Request $request, Order $order)
	{
		$validated = $request->validate([
			'status' => 'required|in:pending,confirmed,shipping,delivered,canceled',
			'total_price' => 'required|numeric|min:0',
			'payment_method' => 'required|string|max:255',
			'shipping_address' => 'required|string|max:255',
			'order_date' => 'required|date',
		]);

		$order->update($validated);
		return response()->json($order->load('orderItems.product'));
	}

	public function destroy(Order $order)
	{
		$order->delete();
		return response()->json(['message' => 'Order deleted']);
	}
}


