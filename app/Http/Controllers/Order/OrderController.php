<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Http\Requests\StoreOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $orders = $user->isAdmin()
            ? Order::with(['user', 'items.product'])->latest()->paginate(10)
            : $user->orders()->with(['items.product'])->latest()->paginate(10);
        $products = Product::get();
        $pendingOrdersCount = Order::where('status', 'pending')->count();

        return view('orders.index', compact('orders','products','pendingOrdersCount'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->get();
        return view('orders.create', compact('products'));
    }

    public function store(StoreOrderRequest $request)
    {
        $order = Auth::user()->orders()->create([
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);

            $file = $item['file'];
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('order_files', $fileName, 'public');

            $order->items()->create([
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'file_path' => $filePath,
            ]);
        }

        $order->update(['total_price' => $order->calculateTotal()]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $validStatuses = ['pending', 'processing', 'completed', 'picked_up'];
        if (!in_array($request->status, $validStatuses)) {
            return back()->withErrors(['status' => 'Invalid status provided.']);
        }

        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated.');
    }
}
