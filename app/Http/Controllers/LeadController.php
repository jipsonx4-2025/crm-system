<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\ContactService;
use App\Services\ContactSources\SourceFactory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    protected ContactService $contactService;
    protected SourceFactory $sourceFactory;

    public function __construct(ContactService $contactService, SourceFactory $sourceFactory)
    {
        $this->contactService = $contactService;
        $this->sourceFactory = $sourceFactory;
    }

    public function index(Request $request)
    {
        $query = Lead::query();
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('account_id')) {
            $query->where('account_id', $request->account_id);
        }
        
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('firstname', 'like', "%{$search}%")
                  ->orWhere('lastname', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('company_name', 'like', "%{$search}%");
            });
        }
        
        $leads = $query->latest()->paginate(15);
        return response()->json($leads);
    }

    public function show(Lead $lead)
    {
        return response()->json($lead);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'account_id' => 'required|exists:accounts,id',
            'organisation_id' => 'nullable|integer',
            'team_id' => 'nullable|integer',
            'activity' => 'nullable|string|max:70',
            'status' => 'nullable|string|max:60',
            'gender' => 'nullable|in:male,female',
            'firstname' => 'nullable|string|max:120',
            'lastname' => 'nullable|string|max:120',
            'postcode' => 'nullable|string|max:20',
            'housenumber' => 'nullable|string|max:10',
            'suffix' => 'nullable|string|max:10',
            'streetname' => 'nullable|string|max:120',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|size:2',
            'birthdate' => 'nullable|date',
            'email' => 'nullable|email|unique:leads,email',
            'phone' => 'nullable|string|max:20',
            'business' => 'nullable|in:0,1',
            'company_name' => 'nullable|string|max:200',
            'contact_person' => 'nullable|string|max:200',
            'planned_date' => 'nullable|date',
            'planned_duration' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead = DB::transaction(function () use ($request, $validator) {
            $data = $validator->validated();
            $data['created_by'] = 1;
            $data['created_ip'] = $request->ip();
            
            $lead = Lead::create($data);
            
            if (!empty($lead->email)) {
                $source = $this->sourceFactory->make('lead', $lead);
                $this->contactService->createFromSource($source);
            }
            
            return $lead;
        });

        return response()->json($lead, 201);
    }

    public function update(Request $request, Lead $lead)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|string|max:60',
            'planned_date' => 'nullable|date',
            'planned_duration' => 'nullable|integer',
            'firstname' => 'nullable|string|max:120',
            'lastname' => 'nullable|string|max:120',
            'email' => 'nullable|email|unique:leads,email,' . $lead->id,
            'phone' => 'nullable|string|max:20',
            'business' => 'nullable|in:0,1',
            'company_name' => 'nullable|string|max:200',
            'contact_person' => 'nullable|string|max:200',
            'streetname' => 'nullable|string|max:120',
            'city' => 'nullable|string|max:100',
            'postcode' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead->update($validator->validated());
        
        // Update/create contact if email exists
        if (!empty($lead->email)) {
            $source = $this->sourceFactory->make('lead', $lead);
            $this->contactService->createFromSource($source);
        }

        return response()->json($lead);
    }

    public function complete(Lead $lead)
    {
        $lead->update([
            'completed_at' => now(),
            'status' => 'completed'
        ]);
        
        // Update contact if email exists
        if (!empty($lead->email)) {
            $source = $this->sourceFactory->make('lead', $lead);
            $this->contactService->createFromSource($source);
        }
        
        return response()->json(['message' => 'Lead marked as completed']);
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return response()->json(['message' => 'Lead deleted']);
    }
}