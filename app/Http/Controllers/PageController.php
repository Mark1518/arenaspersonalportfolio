<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class PageController extends Controller
{
    /**
     * Display the home page
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Display the about page
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Display the portfolio page
     */
    public function portfolio()
    {
        return view('portfolio');
    }

    /**
     * Display the contact page
     */
    public function contact()
    {
        return view('contact');
    }

    /**
     * Handle the contact form submission
     */
    public function contactSubmit(Request $request)
    {
        // Validate the form data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|in:general,support,business,feedback,other',
            'message' => 'required|string|max:1000',
        ], [
            // Custom error messages
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please select a subject.',
            'subject.in' => 'Please select a valid subject.',
            'message.required' => 'Please enter your message.',
            'message.max' => 'Your message cannot exceed 1000 characters.',
        ]);

        try {
            // Send email notification
            $this->sendContactEmail($validatedData);
            
            // Log the contact submission
            Log::info('Contact form submitted', [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'subject' => $validatedData['subject']
            ]);

            return redirect()->back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
            
        } catch (\Exception $e) {
            Log::error('Contact form submission failed: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Sorry, there was an error sending your message. Please try again.')
                ->withInput();
        }
    }

    /**
     * Send contact email notification
     */
    private function sendContactEmail($data)
    {
        try {
            // Send notification email to admin
            Mail::send('emails.contact', $data, function ($message) use ($data) {
                $message->from(config('mail.from.address'), config('mail.from.name'));
                $message->replyTo($data['email'], $data['name']);
                $message->to(config('mail.contact_email', 'admin@yoursite.com'));
                $message->subject('Contact Form: ' . ucfirst($data['subject']));
            });

            // Optional: Send confirmation email to user
            Mail::send('emails.contact-confirmation', $data, function ($message) use ($data) {
                $message->from(config('mail.from.address'), config('mail.from.name'));
                $message->to($data['email'], $data['name']);
                $message->subject('Thank you for contacting us');
            });
        } catch (\Exception $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
            throw $e;
        }
    }
}