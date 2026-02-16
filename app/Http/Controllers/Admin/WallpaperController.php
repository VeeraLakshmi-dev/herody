<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;  
use Illuminate\Http\Request;
use App\Wallpaper;

class WallpaperController extends Controller
{
    // Show Blade page (web upload form)
    public function create()
    {
        return view('wallpaper.create');
    }
    
    public function show()
    {
        $wallpapers = Wallpaper::orderBy('id', 'desc')->paginate(10);
        return view('wallpaper.show', compact('wallpapers'));
    }


   public function store(Request $request)
{
    $this->validate($request, [
        'image.*'   => 'required|image|max:2048',
        'category'  => 'required|string',
    ]);

    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = base_path('assets/wallpaper');

            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $image->move($destinationPath, $filename);

            Wallpaper::create([
                'filename' => $filename,
                'category' => $request->category,
            ]);
        }

        return redirect()->back()->with('success', 'Images uploaded successfully!');
    }

    return redirect()->back()->with('error', 'No images uploaded!');
}


    // API - Get all uploaded wallpapers
   public function apiList(Request $request)
{
    $query = Wallpaper::query();

    if ($request->has('category')) {
        $query->where('category', $request->category);
    }

    $wallpapers = $query->get()->map(function ($wallpaper) {
        return [
            'id'       => $wallpaper->id,
            'filename' => $wallpaper->filename,
            'category' => $wallpaper->category,
            'url'      => url('assets/wallpaper/'.$wallpaper->filename),
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $wallpapers
    ]);
}

}
