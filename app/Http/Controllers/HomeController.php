<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Redirect langsung ke prediksi jika sudah login
        if (Auth::check()) {
            return redirect()->route('prediction.index');
        }
        
        // Jika belum login, tampilkan landing page atau login
        return view('welcome');
    }
}