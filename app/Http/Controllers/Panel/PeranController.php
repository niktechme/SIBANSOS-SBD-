<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PeranRequest;
use App\Support\ModulIzin;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PeranController extends Controller
{
    public function index(): View
    {
        return view('panel.peran.index', [
            'perans' => Role::with('permissions')->orderBy('name')->withCount('users')->get(),
        ]);
    }

    public function edit(Role $peran): View
    {
        return view('panel.peran.edit', [
            'peran' => $peran->loadMissing('permissions'),
            'kelompok' => ModulIzin::kelompok(Permission::orderBy('name')->pluck('name')),
        ]);
    }

    public function update(PeranRequest $request, Role $peran): RedirectResponse
    {
        $peran->syncPermissions($request->validated('permissions', []));

        activity()->performedOn($peran)->log('mengubah hak akses peran');

        return redirect()->route('panel.peran.index')->with('sukses', 'Hak akses peran '.$peran->name.' berhasil diperbarui.');
    }
}
