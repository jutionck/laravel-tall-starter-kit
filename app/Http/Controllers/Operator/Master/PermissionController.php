<?php

namespace App\Http\Controllers\Operator\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index()
    {
        return view('operator.permissions.index');
    }

    public function create()
    {
        return view('operator.permissions.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:permissions,name'],
        ]);

        Permission::create([
            'name' => trim($validated['name']),
            'guard_name' => 'web'
        ]);

        return redirect()->route('operator.permissions.index')
            ->with('success', 'Permission berhasil dibuat.');
    }

    public function edit(Permission $permission)
    {
        return view('operator.permissions.edit', compact('permission'));
    }

    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('permissions', 'name')->ignore($permission->id)],
        ]);

        $permission->update([
            'name' => trim($validated['name'])
        ]);

        return redirect()->route('operator.permissions.index')
            ->with('success', 'Permission berhasil diperbarui.');
    }

    public function destroy(Permission $permission)
    {
        if ($permission->roles()->exists()) {
            return redirect()->route('operator.permissions.index')
                ->with('error', 'Permission ini tidak dapat dihapus karena masih terkait dengan satu atau lebih Role.');
        }

        $permission->delete();

        return redirect()->route('operator.permissions.index')
            ->with('success', 'Permission berhasil dihapus.');
    }
}
