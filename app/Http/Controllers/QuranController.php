<?php

namespace App\Http\Controllers;

class QuranController extends Controller
{
    public function index()
    {
        return view('quran');
    }

    public function redirect()
    {
        return redirect('https://quran.nu.or.id/');
    }
}
