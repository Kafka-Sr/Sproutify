<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;                   // Tambahkan jika Anda butuh Request
use App\Http\Controllers\Controller;            // Pastikan import Controller

class FirebaseController extends Controller
{
    public function create(Request $request)     // inject Request jika perlu
    {
        // Ambil instance Database Firebase yang sudah Anda bind
        $database  = app('firebase.database');
        $reference = $database->getReference('users');

        $newUser = $reference->push([
            'name'       => 'John Doe',
            'email'      => 'john@example.com',
            'created_at' => now()->toDateTimeString(),
        ]);

        return response()->json([
            'message'      => 'User berhasil ditambahkan',
            'firebase_key' => $newUser->getKey(),
        ]);
    }
}
