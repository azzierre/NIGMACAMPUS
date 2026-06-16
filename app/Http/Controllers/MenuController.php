<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;         // <-- tambahin ini
use App\Models\SidebarMenu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
public function index()
{
    $roles = Role::all(); // perbaikan

    $menus = SidebarMenu::orderBy('order', 'asc')
        ->get()
        ->map(function ($menu) {
            $permissions = json_decode($menu->permissions, true);

            $menu->roles = $permissions
                ? Role::whereIn('id', $permissions)->get() // perbaikan
                : collect();

            return $menu;
        });

    $bootstrapIcons = [
        'bi-house','bi-gear','bi-person','bi-bell','bi-envelope','bi-check-circle',
        'bi-x-circle','bi-search','bi-star','bi-heart','bi-lock','bi-unlock','bi-pencil',
        'bi-trash','bi-plus','bi-dash','bi-camera','bi-file','bi-folder','bi-download',
        'bi-image','bi-chat','bi-upload','bi-calendar','bi-clock','bi-list','bi-grid',
        'bi-map','bi-globe','bi-info-circle','bi-question-circle','bi-exclamation-circle',
        'bi-arrow-right','bi-arrow-left','bi-arrow-up','bi-arrow-down','bi-arrow-down-up',
        'bi-arrow-left-right','bi-arrow-repeat','bi-link','bi-box-arrow-right','bi-cart',
        'bi-bag','bi-tag','bi-eye','bi-eye-slash','bi-bookmark','bi-share','bi-telephone'
    ];

    return view('modules.menu-settings.index', [
        'roles' => $roles,
        'menus' => $menus,
        'allMenus' => $menus,
        'bootstrapIcons' => $bootstrapIcons // jangan pakai ()
    ]);
}


    public function store(Request $request)
    {
        $field = $request->validate([
            'name' => 'required|string',
            'icon' => 'nullable|string',
            'order' => 'nullable|integer',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:roles,id',
            'parent' => 'nullable|integer',
        ]);

        $proses = SidebarMenu::create([
            'name' => $field['name'],
            'icon' => $field['icon'],
            'order' => $field['order'],
            'permissions' => !empty($field['permissions']) ? json_encode($field['permissions']) : null,
            'parent_id' => $field['parent'] ?? null,
        ]);

        return $proses
            ? redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan')
            : redirect()->route('menu.index')->with('error', 'Menu gagal ditambahkan');
    }

public function edit($id)
{
    $roles = Role::all();

    // Ambil semua menu untuk dropdown parent, beserta roles masing-masing
    $menus = SidebarMenu::orderBy('order', 'asc')
        ->get()
        ->map(function ($menu) {
            $permissions = json_decode($menu->permissions, true);

            $menu->roles = $permissions
                ? Role::whereIn('id', $permissions)->get()
                : collect();

            return $menu;
        });

    // Ambil menu yang ingin diedit
    $selectedMenu = SidebarMenu::findOrFail($id);

    // Decode permissions supaya blade bisa implode
    $selectedMenu->permissions = json_decode($selectedMenu->permissions, true);

    $bootstrapIcons = [
        'bi-house',
        'bi-gear',
        'bi-person',
        'bi-envelope',
        'bi-list',
    ];

    return view('modules.menu-settings.edit', [
        'selectedMenu'   => $selectedMenu,
        'allMenus'       => $menus,           // untuk select parent menu
        'roles'          => $roles,           // kalau perlu roles di view
        'bootstrapIcons' => $bootstrapIcons   // untuk pilihan icon
    ]);
}

public function update(Request $request, SidebarMenu $menu)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'icon' => 'nullable|string|max:255',
        'order' => 'nullable|integer',
        'url_path' => 'nullable|string|max:255',
        'permissions' => 'nullable|string', // input dari form, pisahkan koma
        'parent' => 'nullable|integer',
    ]);

    // Ubah permissions string jadi array dan simpan sebagai JSON
    $data['permissions'] = $data['permissions'] ? explode(',', $data['permissions']) : [];
    $menu->update([
        'name' => $data['name'],
        'icon' => $data['icon'],
        'order' => $data['order'] ?? 0,
        'url_path' => $data['url_path'],
        'permissions' => json_encode($data['permissions']), // simpan sebagai JSON
        'parent_id' => $data['parent'] ?? null,
    ]);

    return redirect()->route('menu.index')->with('success', 'Menu berhasil diupdate');
}



    public function destroy($id)
    {
        try {
            $menu = SidebarMenu::findOrFail($id);
            $menu->delete();

            return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('menu.index')->with('error', 'Terjadi kesalahan saat menghapus menu.');
        }
    }

    public function trash()
    {
        $trashedMenus = SidebarMenu::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
        return view('pages.menu-settings.softdelete', compact('trashedMenus'));
    }

    public function restore($id)
    {
        $menu = SidebarMenu::onlyTrashed()->findOrFail($id);
        $menu->restore();

        return redirect()->route('menu.trash')->with('success', 'Menu berhasil dipulihkan');
    }

    public function forceDelete($id)
    {
        $menu = SidebarMenu::onlyTrashed()->findOrFail($id);
        $menu->forceDelete();

        return redirect()->route('menu.trash')->with('success', 'Menu berhasil dihapus permanen');
    }
}
