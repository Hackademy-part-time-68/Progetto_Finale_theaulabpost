<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;


class ContactController extends Controller
{
   
    public function showContacts()
    {
        return view('contacts', [
            'title' => 'Contattaci',
        ]);
    }

   
    public function contactsSend(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ], [
            'name.required' => 'Il nome è un campo obbligatorio',
            'email.required' => 'L\'email è un campo obbligatorio',
            'email.email' => 'L\'email deve essere valida',
            'message.required' => 'Il messaggio è un campo obbligatorio',
        ]);
        
        $mail = new ContactMail($validated['name'], $validated['email'], $validated['message']);
        
        Mail::to('admin@example.com')->send($mail);
        
        return redirect()->route('contacts')->with('success', 'Messaggio inviato con successo!');
        
        // dump($request->all())   per vedere tutti i dati inviati
        // dump($request->only(['name', 'email']))  per vedere solo alcuni campi
        // dump($request->except(['_token']))  per vedere tutti i dati tranne alcuni
    }                                                                                                
}