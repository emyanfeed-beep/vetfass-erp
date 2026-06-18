<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactRequest;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function index(): View
    {
        return view('website.contact.index');
    }

    /**
     * Store a new contact inquiry.
     */
    public function store(ContactRequest $request): RedirectResponse
    {
        ContactInquiry::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'city' => $request->city,
            'business_type' => $request->business_type,
            'message' => $request->message,
        ]);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Thank you for your inquiry! We will get back to you soon.');
    }
}