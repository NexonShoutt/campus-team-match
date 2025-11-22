<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Query Dasar: Ambil user lain yg statusnya "Available"
        $query = User::where('id', '!=', Auth::id())
                     ->where('is_available', true);

        // 2. Logika Pencarian (Search)
        if ($request->has('search') && $request->search != null) {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%$search%")         // Cari Nama
                  ->orWhere('nim', 'LIKE', "%$search%")        // Cari NIM
                  ->orWhereHas('skills', function($q) use ($search) { 
                      $q->where('name', 'LIKE', "%$search%");  // Cari Skill
                  });
            });
        }

        // 3. Ambil data dengan Pagination (10 per halaman)
        $users = $query->with('skills')->paginate(10);

        return view('home', compact('users'));
    }
}