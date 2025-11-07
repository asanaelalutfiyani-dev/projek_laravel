<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class Kontak extends Controller
{
    function index(){
        return view('kontak');
    }

    function kirim(Request $request){
        $nama = $request->input('nama');
        $email = $request->input('email');
        $no_hp = $request->input('no_hp');
        $pesan = $request->input('pesan');

        $text = "nama: $nama\nemail: $email\nno_hp: $no_hp\npesan: $pesan";
        $no_tujuan = "62882006930896";
        $url = "https://api.whatsapp.com/send?phone=$no_tujuan&text=" . urlencode($text);
        
        return redirect()->away($url);
    }
}