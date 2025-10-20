<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginAdminController extends Controller
{
    public function index()
    {
        return view(view:'site.loginAdmin');
    }

    public function submissao(Request $request)
    {
        ddd($request->all());
    }

}
