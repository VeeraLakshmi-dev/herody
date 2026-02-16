<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ExtraGig;
use Illuminate\Http\Request;

class ExtraGigController extends Controller
{
    public function index()
    {
        $records = ExtraGig::all();
        return view('admin.extragig.index', compact('records'));
    }

    public function create()
    {
        return view('admin.extragig.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' =>'required',
            'description' => 'required',
            'link' => 'nullable|url'
        ]);

        ExtraGig::create($request->all());

        return redirect()->route('admin.extragig.index')
                         ->with('success', 'Record created successfully.');
    }

    public function show($id)
    {
        $record = ExtraGig::findOrFail($id);
        return view('admin.extragig.show', compact('record'));
    }

    public function edit($id)
    {
        $record = ExtraGig::findOrFail($id);
        return view('admin.extragig.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' =>'required',
            'description' => 'required',
            'link' => 'nullable|url'
        ]);

        $record = ExtraGig::findOrFail($id);
        $record->update($request->all());

        return redirect()->route('admin.extragig.index')
                         ->with('success', 'Record updated successfully.');
    }

    public function destroy($id)
    {
        $record = ExtraGig::findOrFail($id);
        $record->delete();

        return redirect()->route('admin.extragig.index')
                         ->with('success', 'Record deleted successfully.');
    }
}
