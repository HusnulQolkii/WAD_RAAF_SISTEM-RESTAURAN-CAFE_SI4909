<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;

class CustomerMenuController extends Controller
{
    // Menampilkan halaman utama pelanggan
    public function index(Request $request)
    {
        // Mengambil seluruh kategori
        $categories = Category::orderBy('nama_kategori')->get();

        // Mengambil data menu beserta kategorinya
        $menuQuery = Menu::with('category')->latest();

        // Filter menu berdasarkan kategori jika dipilih
        if ($request->filled('category')) {
            $menuQuery->where('category_id', $request->category);
        }

        // Membatasi tampilan menjadi 12 menu per halaman
        $menus = $menuQuery->paginate(12)->withQueryString();

        return view('pelanggan.index', compact(
            'categories',
            'menus'
        ));
    }

    // Menampilkan detail menu untuk pelanggan
    public function show(Menu $menu)
    {
        $menu->load('category');

        return view('pelanggan.detail', compact('menu'));
    }
}
