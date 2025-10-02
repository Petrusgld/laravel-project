<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function profile()
{
    $data = [
        'nama' => 'Ghazy', 
        'kelas' => 'XI PPLG',
        'sekolah' => 'SMK Raden Umar Said'
    ];
    return view('profile', $data, [
        'title' => "Profile"
    ]);
}
}
