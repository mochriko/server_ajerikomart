<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    /**
     * Display a listing of the staff.
     */
    public function index()
    {
        $staff = Staff::all();
        return response()->json($staff);
    }

    /**
     * Display the specified staff.
     */
    public function show($id)
    {
        $staff = Staff::find($id);
        if (! $staff) {
            return response()->json(['message' => 'Staff not found'], 404);
        }

        return response()->json($staff);
    }

    /**
     * Store a newly created staff in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:staff,username',
            'password' => 'required|string|min:6',
            'nama' => 'required|string',
            'role' => 'required|string',
        ]);

        // Read inputs from form-data explicitly
        $data = $request->only(['username', 'password', 'nama', 'role']);

        $data['password'] = Hash::make($data['password']);

        $staff = Staff::create($data);

        return response()->json($staff, 201);
    }

    /**
     * Update the specified staff in storage.
     */
    public function update(Request $request, $id)
    {
        $staff = Staff::find($id);
        if (! $staff) {
            return response()->json(['message' => 'Staff not found'], 404);
        }
        $validated = $request->validate([
            'username' => ['sometimes', 'string', Rule::unique('staff', 'username')->ignore($staff->id)],
            'password' => 'sometimes|string|min:6',
            'nama' => 'sometimes|string',
            'role' => 'sometimes|string',
        ]);

        // Read inputs from form-data explicitly; keep only allowed fields
        $data = $request->only(['username', 'password', 'nama', 'role']);

        // If password provided, hash it; otherwise remove from data so it isn't overwritten
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $staff->update($data);

        return response()->json($staff);
    }

    /**
     * Remove the specified staff from storage.
     */
    public function destroy($id)
    {
        $staff = Staff::find($id);
        if (! $staff) {
            return response()->json(['message' => 'Staff not found'], 404);
        }

        $staff->delete();

        return response()->json(null, 204);
    }
}
