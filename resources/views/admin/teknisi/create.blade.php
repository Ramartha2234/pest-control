@extends('layouts.admin')

@section('title', 'Tambah Teknisi Baru - CV. Ambius')
@section('page_title', 'Tambah Teknisi Baru')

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

        <form id="form-tambah-teknisi" action="{{ route('admin.teknisi.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Info Banner --}}
            <div class="rounded-xl bg-amber-50 border border-amber-200/80 p-4 text-xs text-amber-900 flex items-start gap-3">
                <svg class="h-5 w-5 text-amber-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="space-y-1">
                    <p class="font-bold text-amber-950">Informasi Pembuatan Akun Teknisi</p>
                    <p class="text-amber-800 text-[11px] leading-relaxed">
                        Data ini sekaligus membuat akun login untuk portal teknisi. Anda dapat menentukan email dan password sendiri, atau membiarkannya kosong untuk menggunakan email otomatis dan kata sandi default: <span class="font-mono font-bold bg-amber-100 px-1 py-0.5 rounded text-amber-900">password</span>.
                    </p>
                </div>
            </div>

            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-700">Nama Lengkap Teknisi <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                       placeholder="Contoh: Dedi Setiadi">
                @error('nama')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="no_telp" class="block text-sm font-semibold text-gray-700">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                <input type="tel" name="no_telp" id="no_telp" value="{{ old('no_telp') }}" required
                       class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                       placeholder="Contoh: 081234567890">
                @error('no_telp')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-100 pt-5 space-y-5">
                <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">Kredensial Login Portal Teknisi</h4>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email (Login)</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                           placeholder="Contoh: dedi@ambius.com atau dedi@gmail.com">
                    <p class="mt-1.5 text-xs text-gray-500">
                        Kosongkan jika ingin sistem membuatkan email otomatis berbasis nama teknisi (contoh: dedi1234@ambius.com).
                    </p>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700">Password Awal Akun</label>
                    <input type="password" name="password" id="password"
                           class="mt-2 block w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm text-gray-900 shadow-sm focus:border-primary-500 focus:ring-primary-500 focus:outline-none"
                           placeholder="Minimal 6 karakter (Default: password)">
                    <p class="mt-1.5 text-xs text-gray-500">
                        Kosongkan jika ingin menggunakan password default: <span class="font-mono font-semibold text-gray-700">password</span>. Teknisi dapat mengubahnya nanti di profil mereka.
                    </p>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="border-t border-gray-100 pt-5">
                <div class="flex items-center">
                    <input type="checkbox" name="is_active" id="is_active" value="1" checked class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="is_active" class="ml-2 block text-sm font-semibold text-gray-700">Aktif (Dapat Ditugaskan ke Lapangan)</label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.teknisi.index') }}" class="rounded-xl px-5 py-3 text-sm font-semibold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </a>
                <button type="button"
                        id="btn-trigger-simpan-teknisi"
                        onclick="confirmSimpanTeknisi()"
                        class="rounded-xl bg-primary-500 hover:bg-primary-600 px-8 py-3 text-sm font-bold text-white shadow-lg transition cursor-pointer hover:scale-[1.01] active:scale-95">
                    Simpan Teknisi &amp; Akun
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: TAMBAH TEKNISI BARU --}}
<div id="modal-confirm-teknisi"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-teknisi-title"
     class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 space-y-5 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        <div class="flex items-start gap-4">
            <div class="h-12 w-12 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <div>
                <h3 id="modal-teknisi-title" class="text-base font-extrabold text-gray-900">
                    Konfirmasi Tambah Teknisi Baru
                </h3>
                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                    Apakah Anda yakin ingin menambahkan teknisi dan membuat akun login ini ke dalam sistem?
                </p>
            </div>
        </div>

        {{-- Ringkasan Data Calon Teknisi --}}
        <div class="rounded-xl bg-gray-50 border border-gray-100 p-4 space-y-2 text-xs">
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Nama Teknisi:</span>
                <span id="modal-preview-nama" class="font-bold text-gray-900 text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">No. Telepon / WA:</span>
                <span id="modal-preview-telp" class="font-bold text-gray-900 font-mono text-right">-</span>
            </div>
            <div class="flex justify-between items-center border-b border-gray-200/60 pb-2">
                <span class="text-gray-500 font-medium">Email Login:</span>
                <span id="modal-preview-email" class="font-semibold text-gray-700 text-right">-</span>
            </div>
            <div class="flex justify-between items-center pt-0.5">
                <span class="text-gray-500 font-medium">Status Akun:</span>
                <span id="modal-preview-status" class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                    Aktif
                </span>
            </div>
        </div>

        {{-- Tombol Aksi Konfirmasi (Batal / Ya, Tambahkan) --}}
        <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button"
                    onclick="closeConfirmTeknisiModal()"
                    class="rounded-xl border border-gray-300 px-5 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-100 transition cursor-pointer">
                Batal
            </button>
            <button type="button"
                    id="btn-confirm-submit-teknisi"
                    onclick="submitTeknisiForm()"
                    class="rounded-xl bg-primary-600 hover:bg-primary-700 px-6 py-2.5 text-xs font-bold text-white shadow-md transition hover:scale-[1.01] active:scale-95 flex items-center gap-1.5 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <span id="btn-confirm-submit-teknisi-text">Ya, Tambahkan Teknisi</span>
            </button>
        </div>
    </div>
</div>

<script>
    function confirmSimpanTeknisi() {
        const form = document.getElementById('form-tambah-teknisi');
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
        const activeInput = document.getElementById('is_active');

        document.getElementById('modal-preview-nama').textContent = namaInput?.value.trim() || '-';
        document.getElementById('modal-preview-telp').textContent = telpInput?.value.trim() || '-';
        document.getElementById('modal-preview-email').textContent = emailInput?.value.trim() || '(Otomatis oleh sistem)';

        const statusEl = document.getElementById('modal-preview-status');
        if (statusEl) {
            if (activeInput && activeInput.checked) {
                statusEl.textContent = 'Aktif (Dapat Ditugaskan)';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200';
            } else {
                statusEl.textContent = 'Nonaktif';
                statusEl.className = 'inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-[11px] font-bold text-gray-700 border border-gray-200';
            }
        }

        const modal = document.getElementById('modal-confirm-teknisi');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }

    function closeConfirmTeknisiModal() {
        const modal = document.getElementById('modal-confirm-teknisi');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function submitTeknisiForm() {
        const form = document.getElementById('form-tambah-teknisi');
        const submitBtn = document.getElementById('btn-confirm-submit-teknisi');
        const submitText = document.getElementById('btn-confirm-submit-teknisi-text');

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
    document.getElementById('modal-confirm-teknisi')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeConfirmTeknisiModal();
        }
    });

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modal-confirm-teknisi');
            if (modal && !modal.classList.contains('hidden')) {
                closeConfirmTeknisiModal();
            }
        }
    });
</script>
@endsection
