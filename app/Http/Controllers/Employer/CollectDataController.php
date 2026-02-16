<?php
namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CollectData;

class CollectDataController extends Controller
{
    public function create()
    {
        return view('collect_data.create');
    }
    

    public function store(Request $request)
    {
        $this->validate($request, [
            'name'    => 'required|max:255',
            'email'   => 'required|email',
            'title'   => 'required|max:255',
            'details' => 'required'
        ]);

        CollectData::create($request->all());

        return redirect()->back()->with('success', 'Data collected successfully!');
    }
    
     public function show()
    {
        $data = CollectData::all(); 
        return view('collect_data.show', compact('data'));
    }
}
