<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class OrderController extends Controller
{

    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->latest()->paginate(5);
        return view('pesanan.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'items.product')->findOrFail($id);
        return view('pesanan.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required']);

        $order = Order::with('items.product')->findOrFail($id);

        // Cek status sebelumnya
        $statusLama = $order->status;

        // Update status
        $order->status = $request->status;
        $order->save();

        // Kurangi stok hanya jika berubah menjadi 'selesai' DAN sebelumnya bukan 'selesai'
        if ($request->status === 'selesai' && $statusLama !== 'selesai') {
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->stock = max(0, $product->stock - $item->quantity);
                    $product->save();
                }
            }
        }

        return redirect()->route('pesanan.index')->with('success', 'Status pesanan diperbarui');
    }


    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('pesanan.index')->with('success', 'Pesanan dihapus');
    }
}

