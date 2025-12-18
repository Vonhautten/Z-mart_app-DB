<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $produk = Product::with('category')->get();
        $kategori = Category::all();
        return view('produk.index', compact('produk', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'id_categories' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
        }

        Product::create([
            'name' => $request->name,
            'id_categories' => $request->id_categories,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk ditambahkan');
    }

    public function update(Request $request, $id)
    {
        $produk = Product::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'id_categories' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageName = $produk->image;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->image->getClientOriginalName();
            $request->image->move(public_path('images'), $imageName);
        }

        $produk->update([
            'name' => $request->name,
            'id_categories' => $request->id_categories,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk diperbarui');
    }

    public function destroy($id)
    {
        $produk = Product::findOrFail($id);
        if ($produk->image && file_exists(public_path('images/'.$produk->image))) {
            unlink(public_path('images/'.$produk->image));
        }
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk dihapus');
    }
}
