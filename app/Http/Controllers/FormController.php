<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
class FormController extends Controller
{
    // Tampilkan form register
    public function register()
    {
        return view('welcome');
    }

    // Proses data dari form
    public function proses(Request $request)
    {
        return view('welcome', [
            'firstname' => $request->firstname,
            'lastname'  => $request->lastname,
            'gender'    => $request->gender,
            'language'  => $request->language ?? [],
            'bio'       => $request->bio
        ]);
    }
}