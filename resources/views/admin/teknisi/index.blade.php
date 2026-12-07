@extends('layouts.admin')

@section('title', 'Kelola Teknisi - CV. Ambius')
@section('page_title', 'Kelola Teknisi')

@section('content')
<div class="space-y-6">
    {{-- Top Action Bar --}}
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-gray-200 shadow-sm">
        <div>
            <h3 class="text-base font-bold text-gray-900">Daftar Teknisi & Akun Lapangan</h3>
            <p class="text-xs text-gray-500 mt-1">Daftar teknisi/karyawan CV. Ambius yang bertugas melakukan pengerjaan lapangan.</p>
        </div>
        <a href="{{ route('admin.teknisi.create') }}" 
           class="inline-flex items-center gap-1.5 rounded-xl bg-primary-600 hover:bg-primary-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition whitespace-nowrap">
            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
            </svg>
            <span>Tambah Teknisi</span>
        </a>
    </div>

    {{-- Search Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-gray-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-3">
        <form action="{{ route('admin.teknisi.index') }}" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
            <div class="relative w-full sm:w-72">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, atau no. telepon teknisi..."
                       class="w-full rounded-xl border border-gray-300 bg-white py-2 pl-9 pr-3 text-xs text-gray-900 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500">
            </div>
            <button type="submit" class="rounded-xl bg-primary-600 px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-primary-700 transition">
                Cari
            </button>
            @if (!empty($search))
                <a href="{{ route('admin.teknisi.index') }}" class="rounded-xl border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition">
                    Reset
                </a>
            @endif
        </form>
        @if (!empty($search))
            <span class="text-xs text-gray-400">Hasil pencarian untuk: <b>"{{ $search }}"</b> ({{ $teknisis->total() }} teknisi)</span>
        @endif
    </div>

    {{-- Table Card --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-[11px] font-bold uppercase tracking-wider text-gray-500 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3.5 whitespace-nowrap">ID</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Nama Teknisi</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">Email (Akun Login)</th>
                        <th class="px-6 py-3.5 whitespace-nowrap">No. Telp / WhatsApp</th>
                        <th class="px-6 py-3.5 text-center whitespace-nowrap">Status Keaktifan</th>
                        <th class="px-6 py-3.5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700">
                    @forelse ($teknisis as $teknisi)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="px-6 py-3.5 font-mono font-bold text-gray-900 whitespace-nowrap">
                                #{{ $teknisi->id }}
                            </td>
                            <td class="px-6 py-3.5 font-bold text-gray-900 whitespace-nowrap">
                                {{ $teknisi->nama }}
                            </td>
                            <td class="px-6 py-3.5 font-mono text-gray-600 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 text-gray-800 font-medium">
                                    <svg class="h-3.5 w-3.5 text-gray-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                                    </svg>
                                    {{ $teknisi->email }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 font-mono font-medium text-gray-600 whitespace-nowrap">
                                {{ $teknisi->no_telp }}
                            </td>
                            <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                @if ($teknisi->is_active)
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-[11px] font-bold bg-rose-100 text-rose-800">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5 justify-center">
                                    <a href="{{ route('admin.teknisi.edit', $teknisi->id) }}" 
                                       class="rounded-xl bg-primary-50 px-3.5 py-1.5 font-bold text-primary-700 hover:bg-primary-100 transition inline-block">
                                        Edit
                                    </a>

                                    <button type="button"
                                            onclick="openDeleteTeknisiModal('{{ route('admin.teknisi.destroy', $teknisi->id) }}', '{{ addslashes($teknisi->nama) }}')"
                                            class="rounded-xl bg-rose-50 px-3.5 py-1.5 font-bold text-rose-700 hover:bg-rose-100 transition inline-block cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                                Belum ada data teknisi terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($teknisis->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $teknisis->links() }}
            </div>
        @endif
    </div>
</div>

{{-- MODAL DECISION KONFIRMASI: HAPUS TEKNISI --}}
<div id="modal-delete-teknisi"
     role="dialog"
     aria-modal="true"
     aria-labelledby="modal-delete-teknisi-title"
     class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl border border-slate-100 text-center space-y-4 animate-in fade-in duration-200" onclick="event.stopPropagation()">
        {{-- Ikon Peringatan Hapus --}}
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-8 ring-rose-50/60">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        </div>

        <div>
            <h3 id="modal-delete-teknisi-title" class="text-base font-extrabold text-slate-900">
                Konfirmasi Hapus Teknisi
            </h3>
            <p class="mt-1.5 text-xs text-slate-500 leading-relaxed">
                Apakah Anda yakin ingin menghapus atau menonaktifkan akun teknisi <span id="modal-delete-nama" class="font-bold text-slate-900"></span>?
            </p>
        </div>

        <div class="rounded-xl bg-amber-50 border border-amber-200/80 p-3 text-left text-[11px] text-amber-800 leading-relaxed flex items-start gap-2">
            <svg class="h-4 w-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p>
                <span class="font-bold text-amber-950">Catatan Sistem:</span> Jika teknisi memiliki riwayat pekerjaan lapangan, statusnya akan dialihkan ke <b>Nonaktif</b> agar riwayat pesanan tetap tersimpan dengan aman.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="grid grid-cols-2 gap-2.5 pt-2">
            <button type="button"
                    onclick="closeDeleteTeknisiModal()"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                Batal
            </button>

            <form id="form-delete-teknisi" action="" method="POST" class="w-full">
                @csrf
                @method('DELETE')
                <button type="submit"
                        id="btn-confirm-delete-submit"
                        class="w-full rounded-xl bg-rose-600 hover:bg-rose-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm transition cursor-pointer active:scale-95">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteTeknisiModal(actionUrl, nama) {
        const form = document.getElementById('form-delete-teknisi');
        const namaSpan = document.getElementById('modal-delete-nama');
        const modal = document.getElementById('modal-delete-teknisi');

        if (form) form.action = actionUrl;
        if (namaSpan) namaSpan.textContent = nama;
        if (modal) modal.classList.remove('hidden');
    }

    function closeDeleteTeknisiModal() {
        const modal = document.getElementById('modal-delete-teknisi');
        if (modal) modal.classList.add('hidden');
    }

    document.getElementById('modal-delete-teknisi')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeDeleteTeknisiModal();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteTeknisiModal();
        }
    });
</script>
@endsection
