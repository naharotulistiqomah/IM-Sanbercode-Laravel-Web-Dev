<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    // Menampilkan halaman form register
    public function register()
    {
        return view('register');
    }

    // Menerima data dari form register lalu menampilkan halaman welcome
    public function welcome(Request $request)
    {
        $firstName = $request->input('first_name');
        $lastName = $request->input('last_name');

        return view('welcome', [
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);
    }
}
