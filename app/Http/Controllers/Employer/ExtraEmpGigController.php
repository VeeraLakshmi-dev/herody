<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\ExtraGig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExtraEmpGigController extends Controller
{
    public function index()
    {
        $records = ExtraGig::where('emp_id', Auth::guard('employer')->id())
            ->orderBy('created_at', 'desc')
            ->get();
        return view('employer.extragig.index', compact('records'));
    }

    public function create()
    {
        return view('employer.extragig.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'description' => 'required',
            'link' => 'nullable|url'
        ]);
        ExtraGig::create([
            'emp_id'      => Auth::guard('employer')->id(),
            'name'        => $request->name,
            'description' => $request->description,
            'link'        => $request->link,
        ]);
        return redirect()->route('employer.extragig.index')
                         ->with('success', 'Record created successfully.');
    }

    public function show($id)
    {
        $record = ExtraGig::findOrFail($id);
        return view('employer.extragig.show', compact('record'));
    }

    public function edit($id)
    {
        $record = ExtraGig::findOrFail($id);
        return view('employer.extragig.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' =>'required',
            'description' => 'required',
            'link' => 'nullable|url'
        ]);

        $record = ExtraGig::where('id', $id)
            ->where('emp_id', Auth::guard('employer')->id())
            ->firstOrFail();
        $record->update([
            'name'        => $request->name,
            'description' => $request->description,
            'link'        => $request->link,
        ]);

        return redirect()->route('employer.extragig.index')
                         ->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        $record = ExtraGig::findOrFail($id);
        $record->delete();

        return redirect()->route('employer.extragig.index')
                         ->with('success', 'Record deleted successfully.');
    }
}
