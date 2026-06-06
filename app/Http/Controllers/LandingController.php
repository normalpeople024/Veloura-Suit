<?php

namespace App\Http\Controllers;

use App\Models\Jas;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $jasCollection = Jas::orderBy('nama')->get();

        return view('landing', compact('jasCollection'));
    }
}