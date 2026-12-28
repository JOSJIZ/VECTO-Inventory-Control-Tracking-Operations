<?php

namespace App\Livewire\AdministratorServe;

use App\Models\Perusahaan;
use App\Models\Role;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class RoleManager extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public ?int $roleId = null;

    public string|int $perusahaanId = '';

    public string $namaRole = '';

    public string|int $levelPrioritas = 1;

    public string $deskripsi = '';

    public function createRole(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editRole(int $id): void
    {
        $this->resetValidation();

        $role = Role::query()->findOrFail($id);

        $this->roleId = $role->id_role;
        $this->perusahaanId = $role->perusahaan_id;
        $this->namaRole = $role->nama_role;
        $this->levelPrioritas = $role->level_prioritas;
        $this->deskripsi = $role->deskripsi ?? '';
        $this->showModal = true;
    }

    public function saveRole(): void
    {
        $validated = $this->validate([
            'perusahaanId' => ['required', 'integer', Rule::exists('perusahaan', 'id_perusahaan')],
            'namaRole' => [
                'required', 'string', 'max:100',
                Rule::unique((new Role)->getTable(), 'nama_role')
                    ->where('perusahaan_id', $this->perusahaanId)
                    ->ignore($this->roleId, 'id_role'),
            ],
            'levelPrioritas' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $payload = [
            'perusahaan_id' => $validated['perusahaanId'],
            'nama_role' => $validated['namaRole'],
            'level_prioritas' => $validated['levelPrioritas'],
            'deskripsi' => $validated['deskripsi'] ?: null,
        ];

        if ($this->roleId) {
            Role::query()->findOrFail($this->roleId)->update($payload);
            session()->flash('status', 'Role berhasil diperbarui.');
        } else {
            Role::query()->create($payload);
            session()->flash('status', 'Role berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteRole(int $id): void
    {
        abort_unless(auth()->user()?->isAdministratorLayanan(), 403);
        $this->resetValidation();

        $role = Role::with('perusahaan')->findOrFail($id);

        if (! $role->perusahaan?->bisaDibersihkan()) {
            $this->addError('role', 'Perusahaan harus ditangguhkan dulu.');

            return;
        }

        if ($role->memberships()->exists()) {
            $this->addError('role', 'Hapus dulu user yang memakai role ini.');

            return;
        }

        $role->delete();
        session()->flash('status', 'Role berhasil dihapus.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['roleId', 'perusahaanId', 'namaRole', 'levelPrioritas', 'deskripsi']);
    }

    public function render()
    {
        return view('livewire.administrator-serve.role-manager', [
            'roles' => Role::query()
                ->with('perusahaan')
                ->withCount('memberships')
                ->latest('id_role')
                ->paginate(10),
            'perusahaanList' => Perusahaan::query()->orderBy('nama_perusahaan')->get(),
        ]);
    }
}
