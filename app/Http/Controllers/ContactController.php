<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact', [
            'nama' => "Jovanco Nicholas Rise",
            'alamat' => "Jln, Gebog, Kudus, JawaTengah",
            'linkedin' => "www.linkedin.com/in/jovanco-nicholas-782921298",
            'repository' => "https://github.com/oceanthesea1/calculator_provider.git",
            'title' => "Contact"
        ]);
    }

    public function contact()
    {
        return view('contact', [
            'nama' => "Jovanco Nicholas Rise",
            'alamat' => "Jln, Gebog, Kudus, JawaTengah",
            'linkedin' => "www.linkedin.com/in/jovanco-nicholas-782921298",
            'repository' => "https://github.com/oceanthesea1/calculator_provider.git",
            'title' => "Contact"
        ]);
    }
}
