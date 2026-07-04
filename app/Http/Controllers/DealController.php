<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Customer;
use Illuminate\Http\Request;

class DealController extends Controller
{
    public function index(Request $request)
    {
        $query = Deal::where('user_id', auth()->id())
            ->with('customer')
            ->latest();

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        $deals = $query->paginate(15);

        return view('deals.index', compact('deals'));
    }

    /**
     * Display deals in Kanban board view.
     */
    public function board()
    {
        $stages = ['new', 'proposal', 'negotiation', 'won', 'lost'];

        $deals = Deal::where('user_id', auth()->id())
            ->with('customer')
            ->get()
            ->groupBy('stage');

        return view('deals.board', compact('deals', 'stages'));
    }

    public function create(Request $request)
    {
        $customers = Customer::where('user_id', auth()->id())
            ->orderBy('name')
            ->get();

        $selectedCustomerId = $request->query('customer_id');

        return view('deals.create', compact('customers', 'selectedCustomerId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'         => 'required|exists:customers,id',
            'title'               => 'required|string|max:255',
            'value'               => 'nullable|numeric|min:0',
            'stage'               => 'required|in:new,proposal,negotiation,won,lost',
            'expected_close_date' => 'nullable|date',
        ]);

        $validated['user_id'] = auth()->id();

        $deal = Deal::create($validated);

        return redirect()
            ->route('deals.show', $deal)
            ->with('success', 'Deal created.');
    }

  public function show(Deal $deal)
{
    $this->authorize('view', $deal);
    $deal->load('customer', 'tasks', 'notes');
    return view('deals.show', compact('deal'));
}

public function edit(Deal $deal)
{
    $this->authorize('update', $deal);
    $customers = Customer::where('user_id', auth()->id())->orderBy('name')->get();
    return view('deals.edit', compact('deal', 'customers'));
}

public function update(Request $request, Deal $deal)
{
    $this->authorize('update', $deal);

    $validated = $request->validate([
        'customer_id'          => 'required|exists:customers,id',
        'title'                => 'required|string|max:255',
        'value'                => 'nullable|numeric|min:0',
        'stage'                => 'required|in:new,proposal,negotiation,won,lost',
        'expected_close_date'  => 'nullable|date',
    ]);
    $deal->update($validated);
    return redirect()->route('deals.show', $deal)->with('success', 'Deal updated.');
}

    /**
     * Update a deal's stage via AJAX.
     */
    public function updateStage(Request $request, Deal $deal)
    {
        $this->authorize('update', $deal);

        $validated = $request->validate([
            'stage' => 'required|in:new,proposal,negotiation,won,lost',
        ]);

        $deal->update([
            'stage' => $validated['stage'],
        ]);

        return response()->json([
            'success' => true,
            'stage'   => $deal->stage,
        ]);
    }

    public function destroy(Deal $deal)
    {
        $this->authorize('delete', $deal);
        $deal->delete();
        return redirect()->route('deals.index')->with('success', 'Deal deleted.');
    }
}
