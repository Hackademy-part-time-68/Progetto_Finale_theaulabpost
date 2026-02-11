<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobApplicationMail;

class JobApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ], [
            'name.required' => 'Il nome è obbligatorio',
            'email.required' => 'L\'email è obbligatoria',
            'email.email' => 'L\'email deve essere valida',
            'message.required' => 'Il messaggio è obbligatorio',
            'cv.required' => 'Il CV è obbligatorio',
            'cv.mimes' => 'Il CV deve essere un file PDF o Word',
            'cv.max' => 'Il CV non può superare i 5MB',
        ]);

        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
            $validated['cv_path'] = $cvPath;
        }

        unset($validated['cv']);

        $application = JobApplication::create($validated);

        Mail::to(config('mail.from.address'))
            ->send(new JobApplicationMail($application));

        return redirect()->back()->with('success', 'Candidatura inviata con successo! Ti contatteremo presto.');
    }
}
