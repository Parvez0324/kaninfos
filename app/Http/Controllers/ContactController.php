<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Http; // ✅ Required for contacting Google
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // 1. Validate Form & reCAPTCHA
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'contactNo' => 'required|string|digits:10',
            'message' => 'nullable|string',
            
            // ✅ Validate that the Checkbox was clicked
            'g-recaptcha-response' => ['required', function ($attribute, $value, $fail) {
                // Connect to Google to verify
                $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => env('RECAPTCHA_SECRET_KEY'),
                    'response' => $value,
                    'remoteip' => request()->ip()
                ]);

                if (!$response->json()['success']) {
                    $fail('Google reCAPTCHA verification failed. Please try again.');
                }
            }],
        ]);

        // 2. Save to Database (Exclude the captcha token)
        $data = $request->only(['name', 'email', 'contactNo', 'message']);
        Contact::create($data);

        // 3. Send Email
        try {
            Mail::to($data['email'])->send(new ContactFormMail($data));
        } catch (\Exception $e) {
            Log::error('Mail sending failed: ' . $e->getMessage());
            return redirect()->route('contact')
                             ->with('error', 'Message could not be sent. Please try again later.')
                             ->withInput();
        }

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully!');
    }
}