<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();

        // user sees only own leads
        if (!auth()->user()->isAdmin()) {
            $query->where('assigned_to', auth()->id());
        }

        // FILTER by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->latest()->paginate(10);

        return view('admin.leads.index', compact('leads'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.leads.create', compact('users'));
    }

    public function store(Request $r)
    {
        $validated = $r->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:leads,email'],
            'phone' => ['required','digits:10','unique:leads,phone'],
            'status' => ['required','in:new,contacted,qualified,lost'],
            'assigned_to' => ['required','exists:users,id'],
        ]);

        Lead::create($validated);

        return redirect()
            ->route('admin.leads.index')
            ->with('success', 'Lead created successfully');
    }

    public function edit(Lead $lead)
    {
        $this->authorizeLead($lead);

        $users = User::all();

        return view('admin.leads.edit', compact('lead','users'));
    }

    public function update(Request $r, Lead $lead)
    {
        $this->authorizeLead($lead);

        $validated = $r->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:leads,email,'.$lead->id],
            'phone' => ['required','digits:10','unique:leads,phone,'.$lead->id],
            'status' => ['required','in:new,contacted,qualified,lost'],
            'assigned_to' => ['required','exists:users,id'],
        ]);

        $lead->update($validated);

        return back()->with('success','Lead updated successfully');
    }

    public function destroy(Lead $lead)
    {
        $this->authorizeLead($lead);

        $lead->delete();

        return back()->with('success','Lead deleted successfully');
    }

    private function authorizeLead($lead)
    {
        if (!auth()->user()->isAdmin() && $lead->assigned_to != auth()->id()) {
            abort(403);
        }
    }
}