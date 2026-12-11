<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PenggunaRequest;
use App\Models\User;
use App\Support\InteraksiTabel;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class PenggunaController extends Controller
{
    use AuthorizesRequests, InteraksiTabel;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $query = $this->queryTabel($request, User::query()->with('roles'), ['name', 'email'], ['name', 'email', 'created_at'], 'created_at');

        if ($request->filled('peran')) {
            $query->role($request->query('peran'));
        }

        return view('panel.pengguna.index', [
            'penggunas' => $query->paginate($this->perHalaman($request))->withQueryString(),
            'perans' => Role::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', User::class);

        return view('panel.pengguna.form', ['perans' => Role::orderBy('name')->get()]);
    }

    public function store(PenggunaRequest $request): RedirectResponse
    {
        $user = User::create($request->only(['name', 'email', 'password']));
        $user->syncRoles($request->validated('roles'));

        activity()->performedOn($user)->log('membuat pengguna');

        return redirect()->route('panel.pengguna.index')->with('sukses', 'Pengguna '.$user->name.' berhasil dibuat.');
    }

    public function edit(User $pengguna): View
    {
        $this->authorize('update', $pengguna);

        return view('panel.pengguna.form', ['pengguna' => $pengguna, 'perans' => Role::orderBy('name')->get()]);
    }

    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $peranBaru = $request->validated('roles');

        if ($this->administratorTerakhir($pengguna) && ! in_array('Administrator', $peranBaru, true)) {
            return back()->with('galat', 'Administrator terakhir tidak bisa diturunkan perannya. Angkat administrator lain dulu.')->withInput();
        }

        $data = $request->only(['name', 'email']);

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $pengguna->update($data);
        $pengguna->syncRoles($peranBaru);

        activity()->performedOn($pengguna)->log('mengubah pengguna');

        return redirect()->route('panel.pengguna.index')->with('sukses', 'Pengguna '.$pengguna->name.' berhasil diperbarui.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        $this->authorize('delete', $pengguna);

        if ($this->administratorTerakhir($pengguna)) {
            return back()->with('galat', 'Administrator terakhir tidak bisa dihapus. Buat pengganti dulu.');
        }

        $pengguna->delete();
        activity()->log('menghapus pengguna '.$pengguna->email);

        return redirect()->route('panel.pengguna.index')->with('sukses', 'Pengguna berhasil dihapus.');
    }

    private function administratorTerakhir(User $pengguna): bool
    {
        return $pengguna->hasRole('Administrator')
            && User::role('Administrator')->count() <= 1;
    }
}
