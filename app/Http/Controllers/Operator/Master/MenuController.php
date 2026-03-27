<?php

namespace App\Http\Controllers\Operator\Master;

use App\Http\Controllers\Controller;
use App\Models\NavigationMenu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    public function index()
    {
        return view('operator.menus.index');
    }

    public function create()
    {
        $permissions = Permission::orderBy('name')->get();
        $parentMenus = NavigationMenu::whereNull('parent_id')->orderBy('order')->get();
        return view('operator.menus.create', compact('permissions', 'parentMenus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'route' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:navigation_menus,id'],
            'order' => ['required', 'integer', 'min:0'],
            'permission_name' => ['nullable', 'string', 'exists:permissions,name'],
            'is_active' => ['boolean'],
        ]);

        NavigationMenu::create([
            'name' => trim($validated['name']),
            'route' => $validated['route'] ? trim($validated['route']) : null,
            'icon' => $validated['icon'] ? trim($validated['icon']) : null,
            'parent_id' => $validated['parent_id'],
            'order' => $validated['order'],
            'permission_name' => $validated['permission_name'] ? trim($validated['permission_name']) : null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('operator.menus.index')
            ->with('success', 'Menu berhasil dibuat.');
    }

    public function edit(NavigationMenu $menu)
    {
        $permissions = Permission::orderBy('name')->get();
        $parentMenus = NavigationMenu::whereNull('parent_id')->where('id', '!=', $menu->id)->orderBy('order')->get();
        
        return view('operator.menus.edit', compact('menu', 'permissions', 'parentMenus'));
    }

    public function update(Request $request, NavigationMenu $menu)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'route' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string'],
            'parent_id' => ['nullable', 'exists:navigation_menus,id', function ($attribute, $value, $fail) use ($menu) {
                if ((int) $value === (int) $menu->id) {
                    $fail('Menu tidak boleh menjadi induk dari dirinya sendiri.');
                }
            }],
            'order' => ['required', 'integer', 'min:0'],
            'permission_name' => ['nullable', 'string', 'exists:permissions,name'],
            'is_active' => ['boolean'],
        ]);

        $menu->update([
            'name' => trim($validated['name']),
            'route' => $validated['route'] ? trim($validated['route']) : null,
            'icon' => $validated['icon'] ? trim($validated['icon']) : null,
            'parent_id' => $validated['parent_id'],
            'order' => $validated['order'],
            'permission_name' => $validated['permission_name'] ? trim($validated['permission_name']) : null,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('operator.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(NavigationMenu $menu)
    {
        if ($menu->children()->exists()) {
            return redirect()->route('operator.menus.index')
                ->with('error', 'Menu ini memiliki sub-menu. Hapus sub-menu terlebih dahulu.');
        }

        $menu->delete();

        return redirect()->route('operator.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
