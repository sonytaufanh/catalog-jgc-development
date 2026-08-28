<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BasicInfoController extends Controller
{
    public function index()
    {
        return view('company-profile.basic-info');
    }

    public function store(Request $request)
    {
        return back()->with('success', 'Info berhasil disimpan.');
    }
}
