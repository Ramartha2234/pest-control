@extends('layouts.admin')

@section('title', 'Ubah Tarif: ' . $tarif->jenis_layanan . ' - CV. Ambius')
@section('page_title', 'Edit Tarif Layanan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.tarif.index') }}" class="text-xs font-semibold text-primary-600 hover:text-primary-800">
            &larr; Kembali ke Katalog Tarif
        </a>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-base font-bold text-gray-900 border-b border-gray-100 pb-3">Edit Tarif Layanan</h3>

        <form id="form-edit-tarif" action="{{ route('admin.tarif.update', $tarif->id_tarif) }}" method="POST" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="jenis_layanan" class="block text-sm font-semibold text-gray-700">Jenis Layanan Hama <span class="text-rose-500">*</span></label>
                <input type="text" name="jenis_layanan" id="jenis_layanan" value="{{ old('jenis_layanan', $tarif->jenis_layanan) }}" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="jenis_properti" class="block text-sm font-semibold text-gray-700">Kategori / Jenis Properti</label>
                    <select name="jenis_properti" id="jenis_properti" class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
                        <option value="">Semua Properti</option>
                        <option value="Rumah Tinggal" {{ old('jenis_properti', $tarif->jenis_properti) === 'Rumah Tinggal' ? 'selected' : '' }}>Rumah Tinggal</option>
                        <option value="Ruko/Restoran" {{ old('jenis_properti', $tarif->jenis_properti) === 'Ruko/Restoran' ? 'selected' : '' }}>Ruko / Restoran / Kafe</option>
                        <option value="Kantor/Gedung" {{ old('jenis_properti', $tarif->jenis_properti) === 'Kantor/Gedung' ? 'selected' : '' }}>Kantor / Gedung Komersial</option>
                        <option value="Gudang/Pabrik" {{ old('jenis_properti', $tarif->jenis_properti) === 'Gudang/Pabrik' ? 'selected' : '' }}>Gudang / Pabrik Industri</option>
                    </select>
                </div>
                <div>
                    <label for="nama_paket" class="block text-sm font-semibold text-gray-700">Nama Paket Layanan</label>
                    <input type="text" name="nama_paket" id="nama_paket" value="{{ old('nama_paket', $tarif->nama_paket) }}"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="tarif_dasar" class="block text-sm font-semibold text-gray-700">Tarif Dasar (Rp) <span class="text-rose-500">*</span></label>
                    <input type="number" name="tarif_dasar" id="tarif_dasar" value="{{ old('tarif_dasar', (int)$tarif->tarif_dasar) }}" required min="0" step="1000"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
                </div>
                <div>
                    <label for="satuan" class="block text-sm font-semibold text-gray-700">Satuan Ukuran <span class="text-rose-500">*</span></label>
                    <input type="text" name="satuan" id="satuan" value="{{ old('satuan', $tarif->satuan) }}" required
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label for="deskripsi" class="block text-sm font-semibold text-gray-700">Deskripsi & Cakupan Penanganan</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">{{ old('deskripsi', $tarif->deskripsi) }}</textarea>
            </div>

            <div class="flex items-center pt-2">
                <input type="checkbox" name="status_aktif" value="1" id="status_aktif" {{ old('status_aktif', $tarif->status_aktif) ? 'checked' : '' }}
                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                <label for="status_aktif" class="ml-2 block text-sm font-medium text-gray-700">Aktifkan tarif ini (Tampil di formulir pemesanan online)</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.tarif.index') }}" class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="button"
                        id="btn-trigger-edit-tarif"
                        onclick="confirmEditTarif()"
                        class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer hover:scale-[1.01] active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: SIMPAN PERUBAHAN TARIF LAYANAN --}}
<div id="modal-confirm-edit-tarif"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-edit-tarif-title"
     class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        <div class="flex items-start gap-4">
            <div class="h-12 w-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h3 id="modal-edit-tarif-title" class="text-base font-extrabold text-gray-900">
                    Konfirmasi Simpan Perubahan
                </h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin memperbarui data tarif layanan ini?
                </p>
            </div>
        </div>

        {{-- Ringkasan Perubahan Data Tarif --}}
        <div class="rounded-xl bg-gray-50 border border-gray-100 p-4 space-y-2 text-xs">
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Jenis Layanan:</span>
                <span id="modal-preview-edit-jenis" class="font-bold text-gray-900 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Kategori Properti:</span>
                <span id="modal-preview-edit-properti" class="font-semibold text-gray-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Nama Paket:</span>
                <span id="modal-preview-edit-paket" class="font-semibold text-gray-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Tarif Dasar:</span>
                <span id="modal-preview-edit-tarif" class="font-extrabold text-emerald-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center pt-0.5">
                <span class="text-gray-500 font-medium">Status Tampil:</span>
                <span id="modal-preview-edit-status" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                    Aktif
                </span>
            </div>
        </div>

        {{-- Tombol Aksi Konfirmasi (Batal / Ya, Simpan) --}}
        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button"
                    onclick="closeConfirmEditTarifModal()"
                    class="rounded-xl border border-gray-300 px-5 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button"
                    id="btn-confirm-submit-edit-tarif"
                    onclick="submitEditTarifForm()"
                    class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:scale-[1.01] active:scale-95 flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span id="btn-confirm-submit-edit-tarif-text">Ya, Simpan Perubahan</span>
            </button>
        </div>
    </div>
</div>

<script>
    function confirmEditTarif() {
        const form = document.getElementById('form-edit-tarif');
        if (!form) return;

        // Validasi form HTML5
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const jenisInput = document.getElementById('jenis_layanan');
        const propertiInput = document.getElementById('jenis_properti');
        const paketInput = document.getElementById('nama_paket');
        const tarifInput = document.getElementById('tarif_dasar');
        const satuanInput = document.getElementById('satuan');
        const statusInput = document.getElementById('status_aktif');

        const jenisVal = jenisInput?.value.trim() || '-';
        const propertiVal = propertiInput?.value ? propertiInput.options[propertiInput.selectedIndex].text : 'Semua Properti';
        const paketVal = paketInput?.value.trim() || 'Paket Standar';
        const tarifVal = parseInt(tarifInput?.value || 0, 10).toLocaleString('id-ID');
        const satuanVal = satuanInput?.value.trim() || 'm2';

        document.getElementById('modal-preview-edit-jenis').textContent = jenisVal;
        document.getElementById('modal-preview-edit-properti').textContent = propertiVal;
        document.getElementById('modal-preview-edit-paket').textContent = paketVal;
        document.getElementById('modal-preview-edit-tarif').textContent = 'Rp ' + tarifVal + ' / ' + satuanVal;

        const statusEl = document.getElementById('modal-preview-edit-status');
        if (statusEl) {
            if (statusInput && statusInput.checked) {
                statusEl.textContent = 'Aktif (Tampil di Form)';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200';
            } else {
                statusEl.textContent = 'Non-Aktif (Disembunyikan)';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-bold text-gray-700 border border-gray-200';
            }
        }

        const modal = document.getElementById('modal-confirm-edit-tarif');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closeConfirmEditTarifModal() {
        const modal = document.getElementById('modal-confirm-edit-tarif');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function submitEditTarifForm() {
        const form = document.getElementById('form-edit-tarif');
        const submitBtn = document.getElementById('btn-confirm-submit-edit-tarif');
        const submitText = document.getElementById('btn-confirm-submit-edit-tarif-text');

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
        }
        if (submitText) {
            submitText.textContent = 'Menyimpan...';
        }

        if (form) {
            form.submit();
        }
    }

    document.getElementById('modal-confirm-edit-tarif')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmEditTarifModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modal-confirm-edit-tarif');
            if (modal && !modal.classList.contains('hidden')) {
                closeConfirmEditTarifModal();
            }
        }
    });
</script>
@endsection
