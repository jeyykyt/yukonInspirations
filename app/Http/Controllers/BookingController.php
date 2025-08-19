<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    // 1) Display the form
    public function show()
    {
        return view('funnels.booking_session');
    }

    // 2) Handle submission
    public function submit(Request $request)
    {
        // a) Validate inputs
        $data = $request->validate([
            'full_name' => 'required|string',
            'phone' => ['required', 'regex:/^((\+63|0)9\d{9}|(\+1)?\d{10})$/'],
            'people' => 'required|integer',
            'kids_ages' => 'nullable|string',
            'notes' => 'required|string',
            'date' => 'required|date',
            'time' => 'required',
            'user_email' => 'required|email',  // Validate the user's email input
        ]);

        // b) Send admin email using your Blade template
        Mail::send('funnels.booking_sent', $data, function ($message) {
            $message
                ->to('jejymalicay@gmail.com') // Admin's email
                ->subject('📸 New Booking Request')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // c) Send a confirmation email to the user
        Mail::send('funnels.booking_sent_user', $data, function ($message) use ($data) {
            $message
                ->to($data['user_email']) // User's email
                ->subject('📸 Your Booking Request Confirmation')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // d) If this is an AJAX call, return JSON; otherwise do the normal redirect
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => '✅ Thanks—your booking request has been sent!'
            ], 200);
        }

        return redirect()
            ->route('booking.show')
            ->with('status', '✅ Thanks—your booking request has been sent!');
    }


 public function submit_minisession(Request $request)
    {
        // a) Validate inputs
        $data = $request->validate([
            'full_name' => 'required|string',
            'people' => 'required|string',
            'kids_ages' => 'nullable|string',
            'notes' => 'required|string',
            'user_email' => 'required|email',  // Validate the user's email input
        ]);

        // b) Send admin email using your Blade template
        Mail::send('funnels.sessions.mini-session-sent', $data, function ($message) {
            $message
                ->to('jejymalicay@gmail.com') // Admin's email
                ->subject('📸 New Summer Mini Session Request')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // c) Send a confirmation email to the user
        Mail::send('funnels.sessions.mini-session-sent-user', $data, function ($message) use ($data) {
            $message
                ->to($data['user_email']) // User's email
                ->subject('📸 Your Summer Mini Session Request Confirmation')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // d) If this is an AJAX call, return JSON; otherwise do the normal redirect
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => '✅ Thanks—your booking request has been sent!'
            ], 200);
        }

return redirect()->route('booked-form')
            ->with('status', '✅ Thanks—your booking request has been sent!');
    }

    public function submit_workshopsession(Request $request)
    {
        // a) Validate inputs
        $data = $request->validate([
            'full_name' => 'required|string',
            'phone' => ['required', 'regex:/^((\+63|0)9\d{9}|(\+1)?\d{10})$/'],
            'address' => 'required|string',
            'user_email' => 'required|email',  // Validate the user's email input
        ]);

        // b) Send admin email using your Blade template
        Mail::send('funnels.workshops.workshop-session-sent', $data, function ($message) {
            $message
                ->to('jejymalicay@gmail.com') // Admin's email
                ->subject('📸 New Spot Reserved for Workshop Session')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // c) Send a confirmation email to the user
        Mail::send('funnels.workshops.workshop-session-sent-user', $data, function ($message) use ($data) {
            $message
                ->to($data['user_email']) // User's email
                ->subject('📸 Your Workshop Session Reserve Confirmation')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // d) If this is an AJAX call, return JSON; otherwise do the normal redirect
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => '✅ Thanks—your booking request has been sent!'
            ], 200);
        }

        return redirect()->route('booked-form')
            ->with('status', '✅ Thanks—your booking request has been sent!');
    }

public function show_mentoring()
{
    return view('funnels.booking_mentoring');
}

    public function submit_mentoring(Request $request)
    {
        $data = $request->validate([
            'full_name'       => 'required|string|max:255',
            'phone' => ['required', 'regex:/^((\+63|0)9\d{9}|(\+1)?\d{10})$/'],
            'email'           => 'required|email',
            'mentoring_type'  => 'required|in:in_person,online',
            'learning_goals'  => 'required|string',
            'date'            => 'required|date',
            'time'            => 'required',
        ]);

        $data['mentoring_type_label'] = $data['mentoring_type'] === 'in_person' ? 'In-Person' : 'Online';

        // Admin email
        Mail::send('funnels.booking-mentoring_sent', $data, function ($message) {
            $message->to('jejymalicay@gmail.com')
                ->subject('🧑‍🏫 New Mentoring Inquiry')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        // User confirmation
        Mail::send('funnels.booking-mentoring_sent_user', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->subject('✅ We received your mentoring request')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => '✅ Thanks—your mentoring request has been sent!'
            ], 200);
        }

        return redirect()->route('booking.show-mentoring')
            ->with('status', '✅ Thanks—your mentoring request has been sent!');
    }

    public function show_contacts()
    {
        // If you have a dedicated contacts page:
        // return view('funnels.contacts');

        // If the form is embedded on an existing page,
        // you may not need this method/page at all.
        return view('contacts'); // adjust to your view if different
    }
    public function submit_contacts(Request $request)
    {
        $data = $request->validate([
            'full_name'    => 'required|string|max:255',
            'email'        => 'required|email',
            'phone'        => ['required', 'regex:/^((\+63|0)9\d{9}|(\+1)?\d{10})$/'],
            'user_message' => 'required|string',
        ]);

        // Build the payload exactly as your blades expect
        $payload = [
            'full_name'    => $data['full_name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'user_message' => $data['user_message'],
        ];

        // 1) Send to Yukon Inspirations (admin)
        \Mail::send('layouts.contacts.contact-sent', $payload, function ($m) use ($data) {
            $m->to('jejymalicay@gmail.com')
                ->subject('📩 New Contact Message')
                ->from(config('mail.from.address'), config('mail.from.name'))
                ->replyTo($data['email'], $data['full_name']);
        });

        // 2) Send a copy to the sender
        \Mail::send('layouts.contacts.contact-sent-user', $payload, function ($m) use ($data) {
            $m->to($data['email'])
                ->subject('We received your message — Yukon Inspirations')
                ->from(config('mail.from.address'), config('mail.from.name'));
        });

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Thanks—your message has been sent! We emailed you a copy.'
            ], 200);
        }

        return back()->with('status', 'Thanks—your message has been sent! We emailed you a copy.');

    }

}
