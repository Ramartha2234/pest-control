@extends('layouts.admin')

@section('title', 'Katalog Tarif Layanan - CV. Ambius')
@section('page_title', 'Kelola Tarif Layanan')

@section('content')
<div class="space-y-6">
    {{-- Header & Tambah Tarif --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h3 class="text-base font-bold text-gray-900">Katalog Tarif & Layanan Pest Control</h3>
            <p class="text-xs text-gray-500 mt-1">Kelola harga estimasi untuk formulir pemesanan online. Tarif non-aktif tidak akan muncul di form publik.</p>
        </div>
        <a href="{{ route('admin.tarif.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-primary-700 transition">
            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Tarif Baru</span>
        </a>
    </div>

    {{-- Tabel Tarif --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Jenis Layanan Hama</th>
                        <th class="px-6 py-4">Paket & Properti</th>
                        <th class="px-6 py-4">Jangkauan Area</th>
                        <th class="px-6 py-4 text-right">Tarif Dasar</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($tarifs as $tarif)
                        <tr class="hover:bg-gray-50/80 transition {{ !$tarif->status_aktif ? 'opacity-60 bg-gray-50/40' : '' }}">
                            <td class="px-6 py-4 font-bold text-gray-900">
                                <div>{{ $tarif->jenis_layanan }}</div>
                                <div class="text-[11px] text-gray-400 font-normal line-clamp-1">{{ $tarif->deskripsi }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-800">{{ $tarif->nama_paket ?: 'Paket Standar' }}</div>
                                <div class="text-[11px] text-primary-700 font-medium">{{ $tarif->jenis_properti ?: 'Semua Properti' }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800">
                                Per {{ $tarif->satuan }}
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-gray-900">
                                Rp {{ number_format($tarif->tarif_dasar, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <form action="{{ route('admin.tarif.toggle', $tarif->id_tarif) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition {{ $tarif->status_aktif ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}" title="Klik untuk mengubah status">
                                        <span class="h-2 w-2 rounded-full {{ $tarif->status_aktif ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                                        {{ $tarif->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="inline-flex items-center gap-1.5 justify-center">
                                    <a href="{{ route('admin.tarif.edit', $tarif->id_tarif) }}" class="rounded-xl bg-primary-50 px-3.5 py-1.5 font-bold text-primary-700 hover:bg-primary-100 transition inline-block">
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="openDeleteTarifModal('{{ route('admin.tarif.destroy', $tarif->id_tarif) }}', '{{ addslashes($tarif->jenis_layanan) }}')"
                                            class="rounded-xl bg-rose-50 px-3.5 py-1.5 font-bold text-rose-700 hover:bg-rose-100 transition inline-block cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Belum ada data tarif layanan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $tarifs->links() }}
        </div>
    </div>

    {{-- TABEL BARU: Tarif Tambahan Area Penanganan (Indoor & Outdoor) --}}
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 bg-gradient-to-r from-emerald-50 via-teal-50 to-white p-6 rounded-2xl border border-emerald-200 shadow-sm">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="text-base font-extrabold text-gray-900">Tabel Tarif Tambahan Area Penanganan</h3>
                </div>
                <p class="text-xs text-gray-600 mt-1 max-w-2xl">
                    Tabel khusus untuk mengatur biaya area penanganan (Indoor vs Outdoor). Biaya ini otomatis diterapkan pada kalkulator pemesanan pelanggan.
                </p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-100 text-emerald-800 font-extrabold text-xs">
                Biaya Tambahan Khusus
            </span>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4">Nama Area Penanganan</th>
                            <th class="px-6 py-4">Kode Identifikasi</th>
                            <th class="px-6 py-4">Cakupan Lokasi / Keterangan</th>
                            <th class="px-6 py-4 text-right">Biaya Tambahan (Rp)</th>
                            <th class="px-6 py-4 text-center">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @forelse ($tarifAreas as $area)
                            <tr class="hover:bg-gray-50/80 transition {{ !$area->status_aktif ? 'opacity-60 bg-gray-50/40' : '' }}">
                                <td class="px-6 py-4 font-bold text-gray-900">
                                    <div class="flex items-center gap-2">
                                        <span class="text-sm font-extrabold">{{ $area->nama_area }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="font-mono text-xs font-bold px-2 py-0.5 rounded bg-gray-100 text-gray-700 uppercase">
                                        {{ $area->kode_area }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    {{ $area->keterangan ?: '-' }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <span class="text-sm font-black {{ (float)$area->biaya_tambahan > 0 ? 'text-amber-700' : 'text-emerald-700' }}">
                                        @if ((float)$area->biaya_tambahan > 0)
                                            + Rp {{ number_format($area->biaya_tambahan, 0, ',', '.') }}
                                        @else
                                            Rp 0 (Tarif Tetap)
                                        @endif
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <form action="{{ route('admin.tarif-area.toggle', $area->id_tarif_area) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold transition {{ $area->status_aktif ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-gray-200 text-gray-600 hover:bg-gray-300' }}" title="Klik untuk mengubah status aktif area">
                                            <span class="h-2 w-2 rounded-full {{ $area->status_aktif ? 'bg-emerald-600' : 'bg-gray-400' }}"></span>
                                            {{ $area->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button type="button"
                                            data-id="{{ $area->id_tarif_area }}"
                                            data-nama="{{ $area->nama_area }}"
                                            data-biaya="{{ (int)$area->biaya_tambahan }}"
                                            data-keterangan="{{ $area->keterangan ?? '' }}"
                                            data-status="{{ $area->status_aktif ? '1' : '0' }}"
                                            onclick="openEditAreaFromButton(this)"
                                            class="inline-flex items-center gap-1.5 rounded-xl bg-primary-50 px-3.5 py-1.5 font-bold text-primary-700 hover:bg-primary-100 transition shadow-sm cursor-pointer">
                                        Ubah Harga
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    Belum ada data tarif area.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Modal Ubah Tarif Area --}}
<div id="modalEditArea" style="z-index: 50;" class="hidden fixed inset-0 overflow-y-auto bg-black/50 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="relative w-full max-w-lg rounded-2xl bg-white p-6 sm:p-7 shadow-2xl space-y-5 animate-scale-in" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
            <h3 class="text-base font-bold text-gray-900">
                Edit Tarif Area Penanganan
            </h3>
            <button type="button" onclick="closeEditAreaModal()" class="text-gray-400 hover:text-gray-600 text-2xl leading-none transition cursor-pointer">
                &times;
            </button>
        </div>

        <form id="formEditArea" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_nama_area" class="block text-sm font-semibold text-gray-700">Nama Area</label>
                <input type="text" name="nama_area" id="edit_nama_area" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                       placeholder="Contoh: Indoor (Dalam Ruangan)">
            </div>

            <div>
                <label for="edit_biaya_tambahan" class="block text-sm font-semibold text-gray-700">
                    Biaya Tambahan (Rp) <span class="text-rose-500">*</span>
                </label>
                <input type="number" name="biaya_tambahan" id="edit_biaya_tambahan" required min="0" step="any"
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none font-semibold"
                       placeholder="0">
                <p class="mt-1.5 text-xs text-gray-500">Masukkan nominal biaya tambahan (contoh: 100000, 150000). Masukkan 0 jika tidak ada biaya tambahan.</p>
            </div>

            <div>
                <label for="edit_keterangan" class="block text-sm font-semibold text-gray-700">Cakupan Lokasi / Keterangan</label>
                <input type="text" name="keterangan" id="edit_keterangan"
                       placeholder="Contoh: Rumah, kantor, kamar, restoran, gudang"
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none">
            </div>

            <div class="flex items-center pt-1">
                <input type="checkbox" name="status_aktif" value="1" id="edit_status_aktif"
                       class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                <label for="edit_status_aktif" class="ml-2 block text-sm font-medium text-gray-700">Aktifkan opsi ini di formulir pemesanan online</label>
            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button" onclick="closeEditAreaModal()"
                        class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition cursor-pointer">
                    Batal
                </button>
                <button type="button"
                        id="btn-trigger-edit-area"
                        onclick="confirmEditArea()"
                        class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-sm font-bold text-white shadow-sm transition cursor-pointer hover:scale-[1.01] active:scale-95">
                    Simpan Perubahan Tarif
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: HAPUS TARIF LAYANAN --}}
<div id="modal-delete-tarif"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-delete-tarif-title"
     style="z-index: 9999;"
     class="fixed inset-0 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 text-center space-y-4 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-8 ring-rose-50/60">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>

        <div>
            <h3 id="modal-delete-tarif-title" class="text-base font-extrabold text-slate-900">
                Konfirmasi Hapus Tarif Layanan
            </h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                Apakah Anda yakin ingin menghapus atau menonaktifkan tarif layanan <span id="modal-delete-tarif-nama" class="font-bold text-slate-900"></span>?
            </p>
        </div>

        <div class="rounded-xl bg-amber-50 border border-amber-200/80 p-3 text-left text-[11px] text-amber-800 leading-relaxed flex items-start gap-2">
            <svg class="h-4 w-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p>
                <span class="font-bold text-amber-950">Catatan Sistem:</span> Jika tarif ini sudah terkait dengan data transaksi pemesanan, sistem akan menonaktifkannya secara otomatis agar histori keuangan pelanggan tetap utuh.
            </p>
        </div>

        <div class="grid grid-cols-2 gap-2.5 pt-2">
            <button type="button"
                    onclick="closeDeleteTarifModal()"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                Batal
            </button>

            <form id="form-delete-tarif" action="" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="btn-confirm-delete-tarif-submit"
                        class="w-full rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition cursor-pointer active:scale-95">
                    Ya, Hapus Tarif
                </button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: PERUBAHAN TARIF AREA --}}
<div id="modalConfirmEditArea"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-confirm-area-title"
     style="z-index: 9999;"
     class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        <div class="flex items-start gap-4">
            <div class="h-12 w-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h3 class="text-base font-extrabold text-gray-900">
                    Konfirmasi Perubahan Tarif Area
                </h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin menyimpan perubahan harga dan ketentuan area penanganan ini?
                </p>
            </div>
        </div>

        {{-- Ringkasan Perubahan Data Area --}}
        <div class="rounded-xl bg-gray-50 border border-gray-100 p-4 space-y-2 text-xs">
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Nama Area:</span>
                <span id="modal-preview-area-nama" class="font-bold text-gray-900 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Biaya Tambahan:</span>
                <span id="modal-preview-area-biaya" class="font-extrabold text-amber-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Cakupan Lokasi:</span>
                <span id="modal-preview-area-ket" class="font-semibold text-gray-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center pt-0.5">
                <span class="text-gray-500 font-medium">Status Aktif:</span>
                <span id="modal-preview-area-status" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                    Aktif
                </span>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button"
                    onclick="closeConfirmEditAreaModal(true)"
                    class="rounded-xl border border-gray-300 px-5 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button"
                    id="btn-confirm-submit-area"
                    onclick="submitEditAreaForm()"
                    class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:scale-[1.01] active:scale-95 flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span id="btn-confirm-submit-area-text">Ya, Simpan Tarif Area</span>
            </button>
        </div>
    </div>
</div>

<script>
    function openDeleteTarifModal(actionUrl, nama) {
        const form = document.getElementById('form-delete-tarif');
        const namaSpan = document.getElementById('modal-delete-tarif-nama');
        const modal = document.getElementById('modal-delete-tarif');

        if (form) form.action = actionUrl;
        if (namaSpan) namaSpan.textContent = nama;
        if (modal) modal.classList.remove('hidden');
    }

    function closeDeleteTarifModal() {
        const modal = document.getElementById('modal-delete-tarif');
        if (modal) modal.classList.add('hidden');
    }

    function openEditAreaModal(id, nama, biaya, keterangan, status) {
        const modal = document.getElementById('modalEditArea');
        const form = document.getElementById('formEditArea');
        form.action = "{{ url('admin/tarif-area') }}/" + id;
        document.getElementById('edit_nama_area').value = nama;
        document.getElementById('edit_biaya_tambahan').value = biaya;
        document.getElementById('edit_keterangan').value = keterangan;
        document.getElementById('edit_status_aktif').checked = Boolean(status);
        modal.classList.remove('hidden');
    }

    function openEditAreaFromButton(btn) {
        const id = btn.getAttribute('data-id');
        const nama = btn.getAttribute('data-nama');
        const biaya = btn.getAttribute('data-biaya');
        const keterangan = btn.getAttribute('data-keterangan');
        const status = btn.getAttribute('data-status') === '1';
        openEditAreaModal(id, nama, biaya, keterangan, status);
    }

    function closeEditAreaModal() {
        const modal = document.getElementById('modalEditArea');
        if (modal) modal.classList.add('hidden');
        closeConfirmEditAreaModal(false);
    }

    function confirmEditArea() {
        const form = document.getElementById('formEditArea');
        if (!form) return;

        // Validasi form HTML5
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const nama = document.getElementById('edit_nama_area')?.value.trim() || '-';
        const rawBiaya = document.getElementById('edit_biaya_tambahan')?.value;
        const biayaVal = rawBiaya !== '' && !isNaN(rawBiaya) ? parseInt(rawBiaya, 10) : 0;
        const keterangan = document.getElementById('edit_keterangan')?.value.trim() || '-';
        const isAktif = document.getElementById('edit_status_aktif')?.checked;

        document.getElementById('modal-preview-area-nama').textContent = nama;
        document.getElementById('modal-preview-area-biaya').textContent = biayaVal > 0 ? '+ Rp ' + biayaVal.toLocaleString('id-ID') : 'Rp 0 (Tarif Tetap)';
        document.getElementById('modal-preview-area-ket').textContent = keterangan;

        const statusEl = document.getElementById('modal-preview-area-status');
        if (statusEl) {
            if (isAktif) {
                statusEl.textContent = 'Aktif';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200';
            } else {
                statusEl.textContent = 'Non-Aktif';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 border border-rose-200';
            }
        }

        // 1. TUTUP modal form edit area agar layar bersih
        const editModal = document.getElementById('modalEditArea');
        if (editModal) {
            editModal.classList.add('hidden');
        }

        // 2. MUNCULKAN modal konfirmasi
        const confirmModal = document.getElementById('modalConfirmEditArea');
        if (confirmModal) {
            confirmModal.classList.remove('hidden');
        }
    }

    function closeConfirmEditAreaModal(reopenEditModal = false) {
        const confirmModal = document.getElementById('modalConfirmEditArea');
        if (confirmModal) {
            confirmModal.classList.add('hidden');
        }

        // Jika user klik Batal di konfirmasi, buka kembali form edit
        if (reopenEditModal) {
            const editModal = document.getElementById('modalEditArea');
            if (editModal) {
                editModal.classList.remove('hidden');
            }
        }
    }

    function submitEditAreaForm() {
        const form = document.getElementById('formEditArea');
        const submitBtn = document.getElementById('btn-confirm-submit-area');
        const submitText = document.getElementById('btn-confirm-submit-area-text');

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

    document.getElementById('modal-delete-tarif')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteTarifModal();
        }
    });

    document.getElementById('modalConfirmEditArea')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmEditAreaModal(true);
        }
    });

    document.getElementById('modalEditArea')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditAreaModal();
        }
    });

    // Close on escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const confirmAreaModal = document.getElementById('modalConfirmEditArea');
            if (confirmAreaModal && !confirmAreaModal.classList.contains('hidden')) {
                closeConfirmEditAreaModal(true);
                return;
            }
            closeEditAreaModal();
            closeDeleteTarifModal();
        }
    });
</script>
@endsection
