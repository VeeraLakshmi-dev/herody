<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Team;
use App\Study;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeamController extends Controller
{
    // List all teams
    public function index()
    {
        $teams = Team::latest()->paginate(20);
        return view('admin.teams.index', compact('teams'));
    }

    // Show create form
    public function create()
    {
        return view('admin.teams.create');
    }

    // Store new team
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'description' => 'nullable|string',
        ]);

        // Auto-generate slug from name
        $slug = $this->generateUniqueSlug($request->name);

        Team::create([
            'name' => $request->name,
            'email' => $request->email,
            'team_slug' => $slug,
            'description' => $request->description,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ]);

        return redirect()->route('admin.teams.index')
            ->with('success', 'Team created successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        return view('admin.teams.edit', compact('team'));
    }

    // Update team
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'description' => 'nullable|string',
        ]);

        // If name changed, update slug too
        if ($team->name != $request->name) {
            $newSlug = $this->generateUniqueSlug($request->name, $id);
            $team->team_slug = $newSlug;
        }

        $team->name = $request->name;
        $team->email = $request->email;
        $team->description = $request->description;
        $team->is_active = $request->has('is_active') ? 1 : 0;
        $team->save();

        return redirect()->route('admin.teams.index')
            ->with('success', 'Team updated successfully!');
    }

    // Delete team
    public function destroy($id)
    {
        $team = Team::findOrFail($id);
        $team->delete();

        return redirect()->route('admin.teams.index')
            ->with('success', 'Team deleted successfully!');
    }

    // Toggle status
    public function toggleStatus($id)
    {
        $team = Team::findOrFail($id);
        $team->is_active = !$team->is_active;
        $team->save();

        return redirect()->back()
            ->with('success', 'Team status updated!');
    }

    // Helper function to generate unique slug
    private function generateUniqueSlug($name, $exceptId = null)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        // Check if slug exists (excluding current team if updating)
        $query = Team::where('team_slug', $slug);
        if ($exceptId) {
            $query->where('id', '!=', $exceptId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $counter;
            
            $query = Team::where('team_slug', $slug);
            if ($exceptId) {
                $query->where('id', '!=', $exceptId);
            }
            
            $counter++;
        }

        return $slug;
    }
    // Update the viewLeads method in TeamController:
    public function viewLeads(Request $request, $id)
    {
        $team = null;
        $leadsQuery = null;
        
        if ($id == 0) {
            // Show default "Herody" leads (team_id is null or 0)
            $leadsQuery = Study::whereNull('team_id')
                         ->orWhere('team_id', 0);
            $teamName = "Herody Default";
        } else {
            $team = Team::findOrFail($id);
            $leadsQuery = Study::where('team_id', $id);
            $teamName = $team->name;
        }
        
        // Add search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $leadsQuery->where(function($query) use ($search) {
                $query->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('tel_mobile', 'like', "%{$search}%");
            });
        }
        
        $leads = $leadsQuery->latest()->paginate(50);
        
        return view('admin.teams.leads', compact('team', 'leads', 'teamName'));
    }
}