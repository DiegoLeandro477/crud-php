<?php

namespace App\Http\Controllers;

class UserController extends Controller
{
    
    public function index()
    {
        // Carregar a view
        return view('users.index');
    }

}
