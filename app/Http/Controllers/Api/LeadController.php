<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();

        if(auth()->user()->role!='admin')
            $query->where('assigned_to',auth()->id());

        if($request->status)
            $query->where('status',$request->status);

        return $query->latest()->paginate(10);
    }

    public function store(Request $req)
    {
        return Lead::create($req->all());
    }

    public function show(Lead $lead)
    {
        if(auth()->user()->role!='admin' && $lead->assigned_to!=auth()->id())
            abort(403);

        return $lead;
    }

    public function update(Request $req, Lead $lead)
    {
        $lead->update($req->all());
        return $lead;
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();
        return ['msg'=>'Deleted'];
    }
}
