<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->type === 'admin') {
            return redirect()->route('site.eixosPerguntasAdmin'); 
        }

        if ($user->type === 'moderador') {
            return redirect()->route('site.relatorios');
        }

        return redirect()->route('question.create'); 
    }
}
