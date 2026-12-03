<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControllerMatricula extends Controller
{
    public function index()
    {
        return view('matricula.index');
    }
    public function create()
    {
        return view('matricula.create');
    }
    public function store()
    {
       
        return redirect()->route('matricula.index');
    }
}
