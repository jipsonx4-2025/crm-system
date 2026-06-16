<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Services\ContactService;
use App\Services\ContactSources\SourceFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AccountController extends Controller
{
    protected ContactService $contactService;
    protected SourceFactory $sourceFactory;

    public function __construct(ContactService $contactService, SourceFactory $sourceFactory)
    {
        $this->contactService = $contactService;
        $this->sourceFactory = $sourceFactory;
    }

    public function index()
    {
        $accounts = Account::latest()->paginate(10);
        return response()->json($accounts);
    }

    public function show($id)
    {
        $account = Account::find($id);
        if (!$account) {
            return response()->json(['message' => 'Account not found'], 404);
        }
        return response()->json($account);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact_first_name' => 'required|string|max:255',
            'contact_last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:accounts',
            'phone' => 'nullable|string',
            'website' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $account = Account::create($validator->validated());
        
        // Create contact from account source
        $source = $this->sourceFactory->make('account', $account);
        $this->contactService->createFromSource($source);

        return response()->json($account, 201);
    }
}