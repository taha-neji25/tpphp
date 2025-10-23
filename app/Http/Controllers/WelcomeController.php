<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        return view('activities');
    }

    public function start($name, $age)
    {
        return view('start_persons', ['nom' => $name, 'agep' => $age]);
    }

    public function create()
    {
        return view('info');
    }
    
    public function store(Request $req)
    {
        return view('afficheForm', compact('req'));
    }
}
