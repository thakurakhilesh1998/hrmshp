<?php

namespace App\Http\Controllers;
use App\Models\Designation;

use Illuminate\Http\Request;

class DesignationController extends Controller
{
    public function index()
    {
        return view('designations.index', [
            'designations' => Designation::orderBy('id')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:designations,name'
        ]);

        Designation::create([
            'name' => $request->name
        ]);

        return back()->with('success', 'Designation added successfully.');
    }

    public function update(Request $request, Designation $designation)
    {
        $request->validate([
            'name' => 'required|unique:designations,name,' . $designation->id
        ]);

        $designation->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Designation updated successfully.');
    }

    public function destroy(Designation $designation)
    {
        $designation->delete();

        return back()->with('success', 'Designation deleted successfully.');
    }
}