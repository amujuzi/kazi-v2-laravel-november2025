<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $requests = \App\Models\ServiceRequest::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('service_requests.index', compact('requests'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('service_requests.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'requester_name' => 'required|string',
            'requester_netid' => 'required|string',
            'location' => 'required|string',
            'issue_type' => 'required|string',
            'description' => 'required|string',
            'priority' => 'required|string',
        ]);

        $shiftTrans = \App\Models\ShiftTransaction::firstOrCreate(
            [
                'post_id' => $request->post_id,
                'date' => now()->toDateString(),
                'status' => 'open'
            ],
            [
                'shift_id' => 1,
                'officer_id' => auth()->id(),
            ]
        );

        \App\Models\ServiceRequest::create([
            'shift_trans_id' => $shiftTrans->id,
            'requester_name' => $request->requester_name,
            'requester_netid' => $request->requester_netid,
            'location' => $request->location,
            'issue_type' => $request->issue_type,
            'description' => $request->description,
            'priority' => $request->priority,
            'status' => 'pending',
        ]);

        return redirect()->route('service-requests.index')->with('success', 'Service request created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
