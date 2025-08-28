<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Histoire;

class WelcomeController extends Controller
{

    public function index()
    {
        $histoires = Histoire::latest()->paginate(10);
        return view('welcome', compact('histoires'));
    }
}