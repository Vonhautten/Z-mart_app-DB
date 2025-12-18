<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::all();
        return view('kategori.index', compact('data'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required']);
        Category::create(['name' => $request->name]);
        return redirect()->route('kategori.index')->with('success', 'Kategori ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Category::findOrFail($id);
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required']);
        $kategori = Category::findOrFail($id);
        $kategori->update(['name' => $request->name]);
        return redirect()->route('kategori.index')->with('success', 'Kategori diperbarui');
    }

    public function destroy($id)
    {
        $kategori = Category::findOrFail($id);
        $kategori->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori dihapus');
    }
}
