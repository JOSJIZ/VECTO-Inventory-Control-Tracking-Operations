<?php

namespace App\Livewire\AdministratorServe;

use App\Models\Perusahaan;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class PerusahaanManager extends Component
{
    use WithPagination;

    public bool $showModal = false;

    public ?int $perusahaanId = null;

    public string $namaPerusahaan = '';

    public string $deskripsiPerusahaan = '';

    public string $alamatPerusahaan = '';

    public string $nomorPerusahaan = '';

    public string $nomorCadangan = '';

    public string $statusLayanan = 'normal';

    public string $statusOperasional = 'dalam_proses';

    public string $tanggalMulaiLayanan = '';

    public string $tanggalAkhirLayanan = '';

    public string|int|float $hargaPerBulan = '0';

    public function createPerusahaan(): void
    {
        $this->resetForm();
        $this->tanggalMulaiLayanan = now()->format('Y-m-d');
        $this->showModal = true;
    }

    public function editPerusahaan(int $id): void
    {
        $this->resetValidation();

        $perusahaan = Perusahaan::query()->findOrFail($id);

        $this->perusahaanId = $perusahaan->id_perusahaan;
        $this->namaPerusahaan = $perusahaan->nama_perusahaan;
        $this->deskripsiPerusahaan = $perusahaan->deskripsi_perusahaan ?? '';
        $this->alamatPerusahaan = $perusahaan->alamat_perusahaan;
        $this->nomorPerusahaan = $perusahaan->nomor_perusahaan;
        $this->nomorCadangan = $perusahaan->nomor_cadangan ?? '';
        $this->statusLayanan = $perusahaan->status_layanan;
        $this->statusOperasional = $perusahaan->status_operasional;
        $this->tanggalMulaiLayanan = $perusahaan->tanggal_mulai_layanan
            ? Carbon::parse($perusahaan->tanggal_mulai_layanan)->format('Y-m-d')
            : '';
        $this->tanggalAkhirLayanan = $perusahaan->tanggal_akhir_layanan
            ? Carbon::parse($perusahaan->tanggal_akhir_layanan)->format('Y-m-d')
            : '';
        $this->hargaPerBulan = (string) $perusahaan->harga_per_bulan;
        $this->showModal = true;
    }

    public function savePerusahaan(): void
    {
        $validated = $this->validate([
            'namaPerusahaan' => [
                'required', 'string', 'max:150',
                Rule::unique('perusahaan', 'nama_perusahaan')->ignore($this->perusahaanId, 'id_perusahaan'),
            ],
            'deskripsiPerusahaan' => ['nullable', 'string'],
            'alamatPerusahaan' => ['required', 'string'],
            'nomorPerusahaan' => ['required', 'string', 'max:20'],
            'nomorCadangan' => ['nullable', 'string', 'max:20'],
            'statusLayanan' => ['required', Rule::in(['normal', 'premium', 'super_premium', 'administrator'])],
            'statusOperasional' => ['required', Rule::in(['dalam_proses', 'berjalan', 'ditangguhkan'])],
            'tanggalMulaiLayanan' => ['required', 'date'],
            'tanggalAkhirLayanan' => ['nullable', 'date', 'after_or_equal:tanggalMulaiLayanan'],
            'hargaPerBulan' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $payload = [
            'nama_perusahaan' => $validated['namaPerusahaan'],
            'deskripsi_perusahaan' => $validated['deskripsiPerusahaan'] ?: null,
            'alamat_perusahaan' => $validated['alamatPerusahaan'],
            'nomor_perusahaan' => $validated['nomorPerusahaan'],
            'nomor_cadangan' => $validated['nomorCadangan'] ?: null,
            'status_layanan' => $validated['statusLayanan'],
            'status_operasional' => $validated['statusOperasional'],
            'tanggal_mulai_layanan' => $validated['tanggalMulaiLayanan'],
            'tanggal_akhir_layanan' => $validated['tanggalAkhirLayanan'] ?: null,
            'harga_per_bulan' => $validated['hargaPerBulan'],
        ];

        if ($this->perusahaanId) {
            Perusahaan::query()->findOrFail($this->perusahaanId)->update($payload);
            session()->flash('status', 'Perusahaan berhasil diperbarui.');
        } else {
            Perusahaan::query()->create($payload);
            session()->flash('status', 'Perusahaan berhasil ditambahkan.');
        }

        $this->closeModal();
    }

    public function deletePerusahaan(int $id): void
    {
        abort_unless(auth()->user()?->isAdministratorLayanan(), 403);
        $this->resetValidation();

        $perusahaan = Perusahaan::query()->findOrFail($id);

        if (! $perusahaan->bisaDibersihkan()) {
            $this->addError('perusahaan', 'Hanya perusahaan yang ditangguhkan (bukan administrator) yang bisa dihapus.');

            return;
        }

        $adaUser = DB::table('company_member_role')->where('perusahaan_id', $id)->exists();

        if ($adaUser || $perusahaan->roles()->exists()) {
            $this->addError('perusahaan', 'Hapus dulu user, lalu role perusahaan ini.');

            return;
        }

        $perusahaan->delete();
        session()->flash('status', 'Perusahaan berhasil dihapus.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->reset([
            'perusahaanId', 'namaPerusahaan', 'deskripsiPerusahaan', 'alamatPerusahaan',
            'nomorPerusahaan', 'nomorCadangan', 'statusLayanan', 'statusOperasional',
            'tanggalMulaiLayanan', 'tanggalAkhirLayanan', 'hargaPerBulan',
        ]);
    }

    public function render()
    {
        $perusahaan = Perusahaan::query()
            ->withCount('roles')
            ->latest('id_perusahaan')
            ->paginate(10);

        return view('livewire.administrator-serve.perusahaan-manager', compact('perusahaan'));
    }
}
