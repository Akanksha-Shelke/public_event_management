<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::orderBy('name')->get();

        return view('admin.organizations', [
            'organizations' => $organizations,
            'pageTitle' => 'Organizations',
            'currentPage' => 'organizations',
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'org_id' => 'required|string|max:50|unique:organizations,org_id',
            'name' => 'required|string|max:255|unique:organizations,name',
            'contact_phone' => 'nullable|string|max:20',
            'contact_email' => 'nullable|email|max:255',
        ]);

        Organization::create([
            'org_id' => $request->org_id,
            'name' => $request->name,
            'contact_phone' => $request->contact_phone,
            'contact_email' => $request->contact_email,
        ]);

        return redirect()->route('admin.organizations.index')->with('success', 'Organization added.');
    }

    public function destroy(Organization $organization)
    {
        $organization->delete();

        return redirect()->route('admin.organizations.index')->with('success', 'Organization removed.');
    }
}
