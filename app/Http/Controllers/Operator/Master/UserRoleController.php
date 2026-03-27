<?php

namespace App\Http\Controllers\Operator\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function index(Request $request)
    {
        return view('operator.user-roles.index');
    }

    public function edit(User $user)
    {
        $roleOptions = $this->getRoleOptions();
        $selectedRoles = $user->roles->pluck('name')->values()->all();

        return view('operator.user-roles.edit', compact('user', 'roleOptions', 'selectedRoles'));
    }

    public function update(Request $request, User $user)
    {
        $allowedRoles = Role::pluck('name')->all();

        $validated = $request->validate([
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::in($allowedRoles)],
        ], [
            'roles.required' => 'Pilih minimal satu role.',
            'roles.min' => 'Pilih minimal satu role.',
        ]);

        $selectedRoles = collect($validated['roles'])
            ->map(fn($role) => (string) $role)
            ->unique()
            ->all();

        $user->syncRoles($selectedRoles);

        return redirect()
            ->route('operator.user-roles.index')
            ->with('success', 'Role pengguna berhasil diperbarui.');
    }

    private function getRoleOptions(): array
    {
        return Role::query()
            ->orderBy('name')
            ->get(['name'])
            ->map(fn(Role $role) => [
                'name' => $role->name,
                'label' => str($role->name)->replace('_', ' ')->title()->toString(),
            ])
            ->all();
    }
}
