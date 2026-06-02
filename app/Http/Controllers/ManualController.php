<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManualController extends Controller
{
    /**
     * Display manuals list.
     */
    public function index()
    {
        return view('manuales.index');
    }
}
