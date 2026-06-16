<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\ContactService;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    public function index()
    {
        $contacts = Contact::latest()->paginate(15);
        return response()->json($contacts);
    }

    public function show($email)
    {
        $contact = Contact::where('email', $email)->first();
        
        if (!$contact) {
            return response()->json(['message' => 'Contact not found'], 404);
        }
        
        return response()->json($contact);
    }
}