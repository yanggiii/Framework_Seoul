<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CobaController extends Controller
{
    public function cakee(){
        return view('cakee');
    }
    public function about(){
        return view('about');
    }

    public function manu(){
        return view('manu');
    }
    public function kontak(){
        return view('kontak');
    }
}
