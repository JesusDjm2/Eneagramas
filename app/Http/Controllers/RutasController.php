<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Evento;
use Illuminate\Http\Request;

class RutasController extends Controller
{
    public function inicio()
    {
        $eventos = Evento::where('publicar', 'Si')
            ->orderBy('fecha', 'desc')
            ->get();
        return view('welcome', compact('eventos'));
    }
    public function talleres()
    {
        return view('nuestros-talleres');
    }
    public function nosotros()
    {
        return view('nosotros');
    }
    public function testimonios()
    {
        return view('testimonios');
    }
    public function contacto()
    {
        return view('contacto');
    }

}
