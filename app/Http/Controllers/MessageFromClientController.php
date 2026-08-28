<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageFromClientController extends Controller
{
    public function manage(Request $request)
    {
        $messages = collect();
        return view('inbox.manage', compact('messages'));
    }
}
