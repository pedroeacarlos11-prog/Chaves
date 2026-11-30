<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function mostrarHome(Request $request): View
    {
        $usuario = $request->attributes->get('usuario');

        return view('home', ['usuario' => $usuario]);
    }
}
