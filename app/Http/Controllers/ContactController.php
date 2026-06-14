<?php

namespace App\Http\Controllers;

use App\Mail\ContactSubmitted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:5000',
        ]);

        $recipient = config('mail.contact_recipient', 'blender.webservices@gmail.com');

        if (is_string($recipient)) {
            $recipient = array_map('trim', explode(',', $recipient));
        }

        Mail::to($recipient)->send(new ContactSubmitted($validated));

        return response()->json([
            'status' => 'success',
            'message' => '¡Consulta enviada con éxito!',
        ]);
    }
}
