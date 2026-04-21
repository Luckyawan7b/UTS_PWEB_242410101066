<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class pageController extends Controller
{
    private function getBooks() {
        return [
            ['judul' => 'Resep Soto Barokah', 'penulis' => 'Imam Karbu', 'stok' => 1],
            ['judul' => 'Ilmu Mahal Teori Graf', 'penulis' => 'Slamet', 'stok' => 15],
            ['judul' => 'Pemecutan AI', 'penulis' => 'Mak Erot', 'stok' => 0],
            ['judul' => 'Mengelola nyali beristri 4', 'penulis' => 'Haji Sukri', 'stok' => 10],

        ];
    }

    public function login() {
        return view('login');
    }

    public function processLogin(Request $request) {
        $request->validate(['username' => 'required']);
        return redirect()->route('dashboard', ['username' => $request->username]);
    }

    public function dashboard(Request $request) {
        $username = $request->query('username', 'Maling');

        // $books = $this->getBooks();
        $books = [
            ['judul' => 'Resep Soto Barokah', 'penulis' => 'Imam Karbu', 'stok' => 1],
            ['judul' => 'Ilmu Mahal Teori Graf', 'penulis' => 'Slamet', 'stok' => 15],
            ['judul' => 'Pemecutan AI', 'penulis' => 'Mak Erot', 'stok' => 0],
            ['judul' => 'Mengelola nyali beristri 4', 'penulis' => 'Haji Sukri', 'stok' => 10],
        ];
        return view('dashboard', compact('username', 'books'));
    }

    public function pengelolaan(Request $request) {
        $username = $request->query('username', 'Maling');

        $books = $this->getBooks();
        return view('pengelolaan', compact('username', 'books'));
    }

    public function profile(Request $request) {
        $username = $request->query('username', 'Maling');
        return view('profile', compact('username'));
    }
}
