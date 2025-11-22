<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BuildingVisitorController extends Controller
{
    public function index()
    {
        $visitors = \App\Models\BuildingVisitor::with(['shiftTransaction.post'])->latest()->paginate(10);
        return view('building_visitors.index', compact('visitors'));
    }

    public function create()
    {
        $posts = \App\Models\Post::where('status', 'active')->get();
        return view('building_visitors.create', compact('posts'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'visitor_name' => 'required|string',
            'visitor_id_info' => 'required|string',
            'company' => 'nullable|string',
            'visit_reason' => 'required|string',
            'contact_number' => 'nullable|string',
            'work_permit' => 'nullable|string',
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

        \App\Models\BuildingVisitor::create([
            'shift_trans_id' => $shiftTrans->id,
            'visitor_name' => $request->visitor_name,
            'visitor_id_info' => $request->visitor_id_info,
            'company' => $request->company,
            'visit_reason' => $request->visit_reason,
            'sign_in_time' => now(),
            'status' => 'signed_in',
            'contact_number' => $request->contact_number,
            'work_permit' => $request->work_permit,
        ]);

        return redirect()->route('building-visitors.index')->with('success', 'Visitor signed in successfully.');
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
