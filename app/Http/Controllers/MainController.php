<?php

namespace App\Http\Controllers;



use App\Models\Post;

class MainController extends Controller
{

    public function index() {
        return view('layouts.app');
    }


}
