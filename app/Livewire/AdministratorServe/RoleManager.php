<?php

namespace App\Livewire\AdministratorServe;

use App\Models\Perusahaan;
use App\Models\Role;
use App\Services\AdministratorServeAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class RoleManager extends Component
{
    use WithPagination;

    public bool $showModal = false;

    #[Locked]
    public ?int $roleId = null;

    public int|string|null $perusahaanId = null;

    public string $namaRole = '';

    public int|string $levelPrioritas = 1;

    public ?string $deskripsi = null;

    public function boot(AdministratorServeAccess $access): void
    {
        abort_unless(Auth::check() && $access->allows(Auth::id()), 403);
    }

    public function createRole(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editRole(int $roleId): void
    {
        $role = Role::findOrFail($roleId);

        $this->resetValidation();
        $this->roleId = $role->id_role;
        $this->perusahaanId = $role->perusahaan_id;
        $this->namaRole = $role->nama_role;
        $this->levelPrioritas = $role->level_prioritas;
        $this->deskripsi = $role->deskripsi;
        $this->showModal = true;
    }

    public function saveRole(): void
    {
        $validated = $this->validate([
            'perusahaanId' => ['required', 'integer', 'exists:perusahaan,id_perusahaan'],
            'namaRole' => [
                'required',
                'string',
                'max:100',
                Rule::unique('role', 'nama_role')
                    ->where('perusahaan_id', $this->perusahaanId)
                    ->ignore($this->roleId, 'id_role'),
            ],
            'levelPrioritas' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
        ], [], [
            'perusahaanId' => 'perusahaan',
            'namaRole' => 'nama role',
            'levelPrioritas' => 'prioritas',
            'deskripsi' => 'deskripsi',
        ]);

        if ($this->roleId) {
            $role = Role::withCount('memberships')->findOrFail($this->roleId);

            if ($role->nama_role === 'administrator' && $validated['namaRole'] !== 'administrator') {
                $this->addError('namaRole', 'Nama role administrator inti tidak dapat diubah.');

                return;
            }

            if ($role->memberships_count > 0 && (int) $validated['perusahaanId'] !== (int) $role->perusahaan_id) {
                $this->addError('perusahaanId', 'Perusahaan role tidak dapat dipindah karena masih digunakan pengguna.');

                return;
            }

            $role->update([
                'perusahaan_id' => $validated['perusahaanId'],
                'nama_role' => $validated['namaRole'],
                'level_prioritas' => $validated['levelPrioritas'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            session()->flash('status', 'Role berhasil diperbarui.');
        } else {
            Role::create([
                'perusahaan_id' => $validated['perusahaanId'],
                'nama_role' => $validated['namaRole'],
                'level_prioritas' => $validated['levelPrioritas'],
                'deskripsi' => $validated['deskripsi'],
            ]);

            session()->flash('status', 'Role berhasil ditambahkan.');
        }

        $this->showModal = false;
        $this->resetForm();
        $this->resetPage();
    }

    public function deleteRole(int $roleId): void
    {
        $role = Role::withCount('memberships')->findOrFail($roleId);

        if ($role->nama_role === 'administrator') {
            $this->addError('role', 'Role administrator inti tidak dapat dihapus.');

            return;
        }

        if ($role->memberships_count > 0) {
            $this->addError('role', 'Role tidak dapat dihapus karena masih digunakan pengguna.');

            return;
        }

        $role->delete();
        session()->flash('status', 'Role berhasil dihapus.');
        $this->resetValidation();
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['roleId', 'perusahaanId', 'namaRole', 'deskripsi']);
        $this->levelPrioritas = 1;
        $this->resetValidation();
    }

    public function render(): View
    {
        return view('livewire.administrator-serve.role-manager', [
            'roles' => Role::with('perusahaan:id_perusahaan,nama_perusahaan')
                ->withCount('memberships')
                ->orderBy('perusahaan_id')
                ->orderBy('level_prioritas')
                ->paginate(10),
            'perusahaanList' => Perusahaan::orderBy('nama_perusahaan')->get([
                'id_perusahaan',
                'nama_perusahaan',
            ]),
        ]);
    }
}
