@extends('layouts.admin')

@section('title', 'Edit Data Teknisi - CV. Ambius')
@section('page_title', 'Edit Data Teknisi')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.teknisi.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-700 flex items-center gap-1">
            &larr; Kembali ke Daftar Teknisi
        </a>
    </div>

    {{-- Form Card --}}
    <div class="relative rounded-2xl border border-gray-100 bg-white p-8 shadow-xl">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-primary-400 to-primary-600 rounded-t-2xl"></div>

        <form id="form-edit-teknisi" action="{{ route('admin.teknisi.update', $teknisi->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-700">Nama Lengkap Teknisi <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $teknisi->nama) }}" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                       placeholder="Contoh: Dedi Setiadi">
                @error('nama')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_telp" class="block text-sm font-semibold text-gray-700">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                <input type="tel" name="no_telp" id="no_telp" value="{{ old('no_telp', $teknisi->no_telp) }}" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                       placeholder="Contoh: 081234567890">
                @error('no_telp')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-100 pt-5 space-y-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Kredensial Login Portal Teknisi</h4>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email (Login) <span class="text-red-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $teknisi->email) }}" required
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                           placeholder="Contoh: dedi@ambius.com">
                    <p class="mt-1.5 text-xs text-gray-500">
                        Alamat email aktif yang digunakan oleh teknisi untuk masuk/login ke portal teknisi.
                    </p>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700">Reset Password (Opsional)</label>
                    <input type="password" name="password" id="password"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                           placeholder="Kosongkan jika tidak ingin mengubah password">
                    <p class="mt-1.5 text-xs text-gray-500">
                        Hanya isi bidang ini jika Anda ingin mereset password akun teknisi ini (minimal 6 karakter).
                    </p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700">Status Keaktifan</label>
                <div class="mt-3 flex items-center gap-4">
                    <label class="inline-flex items-center text-sm font-semibold text-gray-700">
                        <input type="radio" name="is_active" value="1" {{ old('is_active', $teknisi->is_active) ? 'checked' : '' }} class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                        <span class="ml-2 text-green-700">Aktif (Dapat Ditugaskan)</span>
                    </label>
                    <label class="inline-flex items-center text-sm font-semibold text-gray-700">
                        <input type="radio" name="is_active" value="0" {{ old('is_active', $teknisi->is_active) ? '' : 'checked' }} class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500">
                        <span class="ml-2 text-red-700">Nonaktif</span>
                    </label>
                </div>
                @error('is_active')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.teknisi.index') }}" class="rounded-xl px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="button"
                        id="btn-trigger-edit-teknisi"
                        onclick="confirmEditTeknisi()"
                        class="rounded-xl bg-primary-500 hover:bg-primary-600 px-8 py-3 text-sm font-bold text-white shadow-lg transition cursor-pointer hover:scale-[1.01] active:scale-95">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: SIMPAN PERUBAHAN TEKNISI --}}
<div id="modal-confirm-edit-teknisi"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-edit-teknisi-title"
     class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        <div class="flex items-start gap-4">
            <div class="h-12 w-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
            </div>
            <div>
                <h3 id="modal-edit-teknisi-title" class="text-base font-extrabold text-gray-900">
                    Konfirmasi Simpan Perubahan
                </h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin memperbarui data dan akun teknisi ini?
                </p>
            </div>
        </div>

        {{-- Ringkasan Perubahan Data Teknisi --}}
        <div class="rounded-xl bg-gray-50 border border-gray-100 p-4 space-y-2 text-xs">
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Nama Teknisi:</span>
                <span id="modal-preview-edit-nama" class="font-bold text-gray-900 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">No. Telepon / WA:</span>
                <span id="modal-preview-edit-telp" class="font-bold text-gray-900 font-mono text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Email Login:</span>
                <span id="modal-preview-edit-email" class="font-semibold text-gray-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Kata Sandi:</span>
                <span id="modal-preview-edit-password" class="text-gray-600 text-right text-[11px] font-medium">Tidak diubah (tetap)</span>
            </div>
            <div class="flex justify-between items-center pt-0.5">
                <span class="text-gray-500 font-medium">Status Keaktifan:</span>
                <span id="modal-preview-edit-status" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                    Aktif
                </span>
            </div>
        </div>

        {{-- Tombol Aksi Konfirmasi (Batal / Ya, Simpan) --}}
        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button"
                    onclick="closeConfirmEditTeknisiModal()"
                    class="rounded-xl border border-gray-300 px-5 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button"
                    id="btn-confirm-submit-edit-teknisi"
                    onclick="submitEditTeknisiForm()"
                    class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:scale-[1.01] active:scale-95 flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span id="btn-confirm-submit-edit-teknisi-text">Ya, Simpan Perubahan</span>
            </button>
        </div>
    </div>
</div>

<script>
    function confirmEditTeknisi() {
        const form = document.getElementById('form-edit-teknisi');
        if (!form) return;

        // Validasi form HTML5 sebelum modal muncul
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Tampilkan preview data yang diisi ke dalam modal
        const namaInput = document.getElementById('nama');
        const telpInput = document.getElementById('no_telp');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const activeRadio = document.querySelector('input[name="is_active"]:checked');

        document.getElementById('modal-preview-edit-nama').textContent = namaInput?.value.trim() || '-';
        document.getElementById('modal-preview-edit-telp').textContent = telpInput?.value.trim() || '-';
        document.getElementById('modal-preview-edit-email').textContent = emailInput?.value.trim() || '-';

        const passEl = document.getElementById('modal-preview-edit-password');
        if (passEl) {
            if (passwordInput && passwordInput.value.length > 0) {
                passEl.textContent = 'Akan direset / diubah';
                passEl.className = 'text-amber-700 font-bold text-[11px]';
            } else {
                passEl.textContent = 'Tidak diubah (tetap)';
                passEl.className = 'text-gray-500 text-[11px]';
            }
        }

        const statusEl = document.getElementById('modal-preview-edit-status');
        if (statusEl) {
            if (activeRadio && activeRadio.value === '1') {
                statusEl.textContent = 'Aktif (Dapat Ditugaskan)';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200';
            } else {
                statusEl.textContent = 'Nonaktif';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 border border-rose-200';
            }
        }

        const modal = document.getElementById('modal-confirm-edit-teknisi');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closeConfirmEditTeknisiModal() {
        const modal = document.getElementById('modal-confirm-edit-teknisi');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function submitEditTeknisiForm() {
        const form = document.getElementById('form-edit-teknisi');
        const submitBtn = document.getElementById('btn-confirm-submit-edit-teknisi');
        const submitText = document.getElementById('btn-confirm-submit-edit-teknisi-text');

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

    // Tutup modal jika user klik di backdrop luar
    document.getElementById('modal-confirm-edit-teknisi')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmEditTeknisiModal();
        }
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modal-confirm-edit-teknisi');
            if (modal && !modal.classList.contains('hidden')) {
                closeConfirmEditTeknisiModal();
            }
        }
    });
</script>
@endsection
