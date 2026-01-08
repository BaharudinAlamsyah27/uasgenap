<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Mengarahkan ke halaman welcome.blade.php yang ada di folder userhome
        return view('userhome.index');
    }

    // Halaman lainnya bisa ditambahkan seperti ini
    public function shop()
    {
        return view('userhome.shop');
    }

    public function checkout()
    {
        return view('userhome.contact');
    }
    public function cart()
    {
        return view('userhome.cart');
    }
    public function contact()
    {
        return view('userhome.contact');
    }
    public function shopdetail()
    {
        return view('userhome.contact');
    }
}
