<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        // anti-spam: هاد الحقل خاصو يبقى خاوي
        if ($request->filled('website')) {
            return redirect()->route('contact');
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'email'   => ['required', 'email', 'max:160'],
            'phone'   => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'name.required'    => 'Veuillez indiquer votre nom.',
            'email.required'   => 'Veuillez indiquer votre email.',
            'email.email'      => 'Adresse email invalide.',
            'subject.required' => 'Veuillez choisir un sujet.',
            'message.required' => 'Veuillez écrire votre message.',
            'message.min'      => 'Votre message est trop court (10 caractères minimum).',
        ]);

        ContactMessage::create($data);

        return redirect()->route('contact')
            ->with('success', 'Merci ! Votre message a bien été envoyé. Nous vous répondrons très vite.');
    }
}
