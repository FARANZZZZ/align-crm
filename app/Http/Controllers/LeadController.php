<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index()
    {
        $leads = Lead::where('user_id', auth()->id())->latest()->paginate(15);
        return view('leads.index', compact('leads'));
    }

    public function create()
    {
        return view('leads.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:100',
        ]);
        $validated['user_id'] = auth()->id();

        Lead::create($validated);
        return redirect()->route('leads.index')->with('success', 'Lead created.');
    }

    public function show(Lead $lead)
    {
        $this->authorize('view', $lead);
        $lead->load('tasks', 'notes');
        return view('leads.show', compact('lead'));
    }

    public function edit(Lead $lead)
    {
        $this->authorize('update', $lead);
        return view('leads.edit', compact('lead'));
    }

    public function update(Request $request, Lead $lead)
    {
        $this->authorize('update', $lead);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'company' => 'nullable|string|max:255',
            'status' => 'required|in:new,contacted,qualified,converted,lost',
        ]);
        $lead->update($validated);
        return redirect()->route('leads.show', $lead)->with('success', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $this->authorize('delete', $lead);
        $lead->delete();
        return redirect()->route('leads.index')->with('success', 'Lead deleted.');
    }

    public function convert(Lead $lead)
    {
        $this->authorize('update', $lead);

        $customer = Customer::create([
            'user_id' => auth()->id(),
            'lead_id' => $lead->id,
            'name' => $lead->name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'company' => $lead->company,
        ]);
        $lead->update(['status' => 'converted']);

        return redirect()->route('customers.show', $customer)->with('success', 'Lead converted to customer.');
    }
}
