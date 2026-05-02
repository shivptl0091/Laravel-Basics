<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StaffController extends Controller
{
    // READ - List all staff
    public function index()
    {
        $staffs = Staff::latest()->get();
        return view('staff.index', compact('staffs'));
    }

    // Show create form
    public function create()
    {
        return view('staff.create');
    }

    // INSERT - Save new staff
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|max:255',
            'email'  => 'required|email|unique:staff,email',
            'phone'  => 'required|max:20',
            'salary' => 'required|numeric|min:0',
            'photo'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('staff_photos', 'public');
        }

        Staff::create([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'salary' => $request->salary,
            'photo'  => $photoPath,
        ]);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member added successfully!');
    }

    // Show edit form
    public function edit(Staff $staff)
    {
        return view('staff.edit', compact('staff'));
    }

    // UPDATE - Update staff
    public function update(Request $request, Staff $staff)
    {
        $request->validate([
            'name'   => 'required|max:255',
            'email'  => 'required|email|unique:staff,email,' . $staff->id,
            'phone'  => 'required|max:20',
            'salary' => 'required|numeric|min:0',
            'photo'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = $staff->photo; // keep old photo by default

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }
            $photoPath = $request->file('photo')->store('staff_photos', 'public');
        }

        $staff->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'salary' => $request->salary,
            'photo'  => $photoPath,
        ]);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member updated successfully!');
    }

    // DELETE - Delete staff
    public function destroy(Staff $staff)
    {
        // Delete photo from storage
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member deleted successfully!');
    }
}
