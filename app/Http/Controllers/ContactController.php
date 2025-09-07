<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function submit(Request $request)
{
    // 1. Validate input
    $validated = $request->validate([
        'name' => 'required|max:255',
        'subject' => 'required|max:255',
        'message' => 'required'
    ]);

    // 2. Send email (to you)
    Mail::to('markangeloarenas15@gmail.com')->send(
        new ContactFormMail($validated)
    );

    // 3. Return success response
    return response()->json(['success' => true]);
}
    }


