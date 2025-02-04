<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreStudentController extends Controller
{
    public function store(Request $request)
    {
        // Dapatkan data dari form input
        $student = [
            'name' => $request->input('name'),
            'grade' => $request->input('grade'),
            'email' => $request->input('email'),
            'address' => $request->input('address')
        ];

        // Sementara kita redirect kembali ke halaman students dan bisa cetak data input
        return redirect('/students')->with('success', 'Data berhasil disimpan!');
    }
}
