<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(Request $request)
    {
        return view('contact', ['email' => $request->query('email')]);
    }

    public function store(Request $request)
    {
        ContactMessage::create($request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|string|max:2000',
        ]));

        return back()->with('success', 'رسالتك وصلت.');
    }
}
