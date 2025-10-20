<?php

namespace App\Http\Controllers\Site\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RespFormController extends Controller
{
    public function index()
    {
        return view(view:'site.admin.respForm');
    }
}
