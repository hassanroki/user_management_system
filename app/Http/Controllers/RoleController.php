<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Index
        $roles = Role::with('permissions')->latest()->get();
        // return $roles;
        return view('backend.pages.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Create
        $permissions = Permission::get();
        return view('backend.pages.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name'       => 'required|unique:roles,name',
            'permission' => 'required',
        ]);

        // Create role
        $role = Role::create(['name' => $request->input('name')]);

        $permissionId = array_map('intval', $request->input('permission'));
        $role->syncPermissions($permissionId);
        flash()->success('Role Create Successfull!');
        return redirect()->route('roles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Edit
        $permissions    = Permission::all();
        $role           = Role::with('Permissions')->findOrFail($id);
        $rolePermission = $role->Permissions->pluck('id')->all();
        return view('backend.pages.roles.edit', compact(['permissions', 'role', 'rolePermission']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validate input
        $request->validate([
            'name'       => 'required|unique:roles,name,' . $id,
            'permission' => 'required',
        ]);

        $role       = Role::findOrFail($id);
        $role->name = $request->input('name');
        $role->save();
        $permissionId = array_map('intval', $request->input('permission'));
        $role->syncPermissions($permissionId);
        flash()->success('Role Update Successfully!');
        return redirect()->route('roles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Delete
        Role::findOrFail($id)->delete();
        sweetalert()->success('Role Delete Successfull!');
        return redirect()->back();
    }
}
