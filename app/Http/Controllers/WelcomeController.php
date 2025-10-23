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
}
