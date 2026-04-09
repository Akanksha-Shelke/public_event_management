<?php

namespace App\Http\Controllers;

use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $teamMembers = TeamMember::where('admin_id', $admin->id)->orderBy('name')->get();

        return view('admin.teams', [
            'teamMembers' => $teamMembers,
            'pageTitle' => 'Team',
            'currentPage' => 'teams',
        ]);
    }

    public function store(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'responsibilities' => 'nullable|string|max:500',
        ]);

        TeamMember::create($validated + ['admin_id' => $admin->id]);

        return redirect()->route('admin.teams.index')->with('success', 'Team member added.');
    }

    public function destroy(TeamMember $teamMember)
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($teamMember->admin_id === $admin->id, 403);

        $teamMember->delete();

        return redirect()->route('admin.teams.index')->with('success', 'Team member removed.');
    }
}
