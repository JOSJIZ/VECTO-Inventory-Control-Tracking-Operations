<?php

namespace App\Livewire\AdministratorServe;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class UserManager extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public ?int $userId = null;

    public string $nama = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public function createUser(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editUser(int $id): void
    {
        $this->resetValidation();

        $user = User::query()->findOrFail($id);

        $this->userId = $user->id_users;
        $this->nama = $user->nama;
        $this->username = $user->username;
        $this->email = $user->email;
        $this->password = '';
        $this->showModal = true;
    }

    public function saveUser(): void
    {
        $validated = $this->validate([
            'nama' => ['required', 'string', 'max:150'],
            'username' => [
                'required', 'string', 'max:100',
                Rule::unique('users', 'username')->ignore($this->userId, 'id_users'),
            ],
            'email' => [
                'required', 'email', 'max:150',
                Rule::unique('users', 'email')->ignore($this->userId, 'id_users'),
            ],
            'password' => [$this->userId ? 'nullable' : 'required', 'string', 'min:8'],
        ]);

        // Password di-hash otomatis oleh cast 'hashed' di model User
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        if ($this->userId) {
            User::query()->findOrFail($this->userId)->update($validated);
            session()->flash('status', 'Pengguna berhasil diperbarui.');
        } else {
            User::query()->create($validated);
            session()->flash('status', 'Pengguna berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deleteUser(int $id): void
    {
        abort_unless(Auth::user()?->isAdministratorLayanan(), 403);
        $this->resetValidation();

        $user = User::with('memberships.perusahaan')->findOrFail($id);

        if (Auth::id() === $user->id_users) {
            $this->addError('user', 'Akun yang sedang digunakan tidak bisa dihapus.');

            return;
        }

        $bolehDihapus = $user->memberships->every(
            fn ($m) => (bool) $m->perusahaan?->bisaDibersihkan()
        );

        if (! $bolehDihapus) {
            $this->addError('user', 'User masih terdaftar di perusahaan yang tidak ditangguhkan.');

            return;
        }

        DB::transaction(function () use ($user) {
            $user->memberships()->delete();
            $user->delete();
        });

        session()->flash('status', 'Pengguna berhasil dihapus.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset(['userId', 'nama', 'username', 'email', 'password']);
    }

    public function render()
    {
        $users = User::query()
            ->with('memberships.perusahaan')
            ->latest('id_users')
            ->paginate(10);

        $membershipCounts = $users->getCollection()
            ->mapWithKeys(fn ($user) => [$user->id_users => $user->memberships->count()]);

        return view('livewire.administrator-serve.user-manager', [
            'users' => $users,
            'membershipCounts' => $membershipCounts,
        ]);
    }
}
