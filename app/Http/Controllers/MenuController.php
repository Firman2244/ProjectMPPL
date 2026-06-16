<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        // Ambil semua menu dari database
        $menus = MenuItem::all();
        return view('menu.index', compact('menus'));
    }

    public function show($id)
    {
        // Cari menu berdasarkan ID, kalau gak ada return 404
        $menu = MenuItem::findOrFail($id);
        return view('menu.show', compact('menu'));
    }
}
