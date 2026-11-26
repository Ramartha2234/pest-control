@extends('layouts.teknisi')

@section('title', 'Penugasan: ' . $pemesanan->kode_pemesanan . ' - Teknisi')

@php
    $statusSurvei = $pemesanan->statusWaktuSurvei();
    $statusKerja = $pemesanan->statusWaktuPengerjaan();
    $tglSurveiRaw = $pemesanan->jadwalPenugasan?->tgl_survei ?? $pemesanan->tgl_survei_diminta;
    $tglSurveiFormat = $tglSurveiRaw ? \Carbon\Carbon::parse($tglSurveiRaw)->locale('id')->translatedFormat('l, d F Y') : '-';
    $tglKerjaRaw = $pemesanan->jadwalPenugasan?->tgl_pengerjaan;
    $tglKerjaFormat = $tglKerjaRaw ? \Carbon\Carbon::parse($tglKerjaRaw)->locale('id')->translatedFormat('l, d F Y') : '-';
@endphp

@section('content')
<div class="space-y-4">
    {{-- Tombol Navigasi Kembali --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('teknisi.tugas') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 hover:text-emerald-900 bg-white border border-slate-200 px-3 py-1.5 rounded-xl shadow-sm transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Tugas
        </a>
        <span class="rounded-xl bg-slate-800 px-3 py-1 font-mono text-xs font-black text-white shadow-sm">
            {{ $pemesanan->kode_pemesanan }}
        </span>
    </div>

    {{-- Banner Pembatalan (Jika Pesanan Cancel) --}}
    @if ($pemesanan->status_pengerjaan === 'Cancel')
        <div class="rounded-2xl border-2 border-rose-300 bg-rose-50 p-4 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-sm">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-black text-rose-900">Pemesanan Ini Telah Dibatalkan</h3>
                    <p class="text-xs text-rose-700 mt-0.5">
                        Dibatalkan oleh: <b>{{ $pemesanan->dibatalkan_oleh ?? 'CV. Ambius Indonesia' }}</b>
                    </p>
                    <p class="text-xs text-rose-800 mt-1 italic bg-white/70 p-2 rounded-lg border border-rose-200">
                        "{{ $pemesanan->alasan_pembatalan ?? 'Tidak ada keterangan pembatalan.' }}"
                    </p>
                    <p class="text-[11px] text-rose-600 mt-1.5 font-semibold">
                        Semua form pengajuan dan aksi teknisi dinonaktifkan untuk pesanan ini.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- Informasi Ringkasan Pelanggan & Lokasi --}}
    <div class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm space-y-3">
        <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pelanggan</span>
                <h2 class="text-lg font-black text-slate-900 leading-tight mt-0.5">{{ $pemesanan->pelanggan->nama }}</h2>
                @if ($pemesanan->pelanggan->nama_usaha)
                    <p class="text-xs font-semibold text-emerald-700">{{ $pemesanan->pelanggan->nama_usaha }}</p>
                @endif
                <p class="text-xs text-slate-500 mt-0.5 font-medium">{{ $pemesanan->pelanggan->no_hp }}</p>
            </div>

            @php
                $statusColor = match($pemesanan->status_pengerjaan) {
                    'Pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'On-Going' => 'bg-sky-100 text-sky-800 border-sky-200',
                    'Done' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'Cancel' => 'bg-rose-100 text-rose-800 border-rose-200',
                    default => 'bg-slate-100 text-slate-800 border-slate-200'
                };
            @endphp
            <div class="text-right flex-shrink-0">
                <span class="inline-block rounded-full border px-3 py-1 text-xs font-extrabold whitespace-nowrap {{ $statusColor }}">
                    {{ $pemesanan->status_pengerjaan }}
                </span>
                <span class="block text-[11px] text-slate-500 mt-1 whitespace-nowrap">
                    Pembayaran: <b class="{{ $pemesanan->status_pembayaran === 'Lunas' ? 'text-emerald-700' : 'text-amber-700' }}">{{ $pemesanan->status_pembayaran }}</b>
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs text-slate-600">
            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="block text-[10px] text-slate-400 uppercase font-bold">Layanan & Properti</span>
                <p class="font-bold text-slate-800 mt-0.5">{{ $pemesanan->tarifLayanan->jenis_layanan ?? '-' }}</p>
                <div class="flex items-center gap-1.5 mt-1 flex-wrap">
                    <span class="text-slate-500">{{ $pemesanan->jenis_properti }} &bull; Area: {{ $pemesanan->ukuran_area ?? '-' }} m²</span>
                    <span class="inline-flex items-center text-[10px] font-bold px-1.5 py-0.5 rounded {{ ($pemesanan->tipe_area ?? 'Indoor') === 'Outdoor' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                        {{ ($pemesanan->tipe_area ?? 'Indoor') === 'Outdoor' ? 'Outdoor (+100k)' : 'Indoor' }}
                    </span>
                </div>
            </div>

            <div class="bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="block text-[10px] text-slate-400 uppercase font-bold">Acuan Estimasi / Final</span>
                <p class="font-extrabold text-emerald-800 text-sm mt-0.5">
                    @if ($pemesanan->harga_final)
                        Rp {{ number_format($pemesanan->harga_final, 0, ',', '.') }} <span class="text-[10px] font-normal text-emerald-600">(Harga Final Disetujui)</span>
                    @else
                        Rp {{ number_format($pemesanan->harga_estimasi, 0, ',', '.') }} <span class="text-[10px] font-normal text-slate-500">({{ ($pemesanan->tipe_area ?? 'Indoor') === 'Outdoor' ? 'Termasuk Outdoor +100k' : 'Tarif Dasar' }})</span>
                    @endif
                </p>
                @if ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas')
                    <div class="mt-2 pt-2 border-t border-slate-200/70 text-[11px] space-y-0.5">
                        <div class="flex items-center justify-between text-slate-500">
                            <span>DP 10% (Lunas Kantor):</span>
                            <span class="font-bold text-emerald-700">-Rp {{ number_format($pemesanan->nominal_dp, 0, ',', '.') }}</span>
                        </div>
                        @php $accDp = $pemesanan->tgl_verifikasi_dp ?? $pemesanan->tgl_bayar_dp; @endphp
                        @if ($accDp)
                            <div class="text-[9.5px] text-emerald-700 font-semibold text-right">
                                Di-ACC: {{ \Carbon\Carbon::parse($accDp)->format('d/m/Y H:i') }} WITA
                            </div>
                        @endif
                        <div class="flex items-center justify-between font-bold text-slate-800 pt-0.5">
                            <span>Sisa yang Wajib Ditagih:</span>
                            <span class="text-xs font-black text-emerald-800">Rp {{ number_format($pemesanan->sisa_pelunasan, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-slate-50 p-3 rounded-2xl border border-slate-100 text-xs">
            <span class="block text-[10px] text-slate-400 uppercase font-bold mb-1">Alamat Lokasi Pengerjaan</span>
            <p class="font-semibold text-slate-800 leading-relaxed">{{ $pemesanan->alamat_lokasi }}</p>
            @if ($pemesanan->keluhan)
                <p class="mt-2 text-slate-600 italic bg-white p-2 rounded-xl border border-slate-200">
                    "{{ $pemesanan->keluhan }}"
                </p>
            @endif
        </div>

        {{-- Hubungi Pelanggan via WhatsApp --}}
        @php
            $waPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $pemesanan->pelanggan->no_hp));
            $waMessage = urlencode("Halo Bapak/Ibu {$pemesanan->pelanggan->nama}, saya " . Auth::user()->nama . " (Teknisi CV. Ambius Indonesia) terkait pemesanan Anda dengan kode {$pemesanan->kode_pemesanan}.");
        @endphp
        <a href="https://wa.me/{{ $waPhone }}?text={{ $waMessage }}"
           target="_blank" rel="noopener"
           class="w-full py-3 px-4 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs flex items-center justify-center gap-2 shadow-sm transition">
            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            Hubungi Pelanggan WhatsApp Langsung
        </a>
    </div>

    {{-- STEPPER ALUR 5 TAHAP PENGERJAAN TEKNISI --}}
    <div class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-5 shadow-sm space-y-4">
        <div class="border-b border-slate-100 pb-3">
            <h3 class="text-sm font-black text-slate-900 flex items-center justify-between">
                <span>Alur Tahapan Penugasan</span>
                <span class="rounded-full bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-[11px] font-bold">
                    Tahap {{ $tahapAktif }} dari 5
                </span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Tombol pengajuan hanya aktif berurutan sesuai tahap yang telah diverifikasi admin.</p>
        </div>

        {{-- Visual Stepper Bar --}}
        <div class="grid grid-cols-5 gap-1 text-center text-[10px] font-bold">
            <div class="p-2 rounded-xl {{ $tahapAktif >= 1 ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400' }}">
                1. Survei
            </div>
            <div class="p-2 rounded-xl {{ $tahapAktif >= 2 ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400' }}">
                2. Hasil
            </div>
            <div class="p-2 rounded-xl {{ $tahapAktif >= 3 ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400' }}">
                3. Kerja
            </div>
            <div class="p-2 rounded-xl {{ $tahapAktif >= 4 ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400' }}">
                4. WO & Bayar
            </div>
            <div class="p-2 rounded-xl {{ $tahapAktif === 5 ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-400' }}">
                5. Selesai
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- TAHAP 1: KEHADIRAN SURVEI LAPANGAN --}}
        {{-- ========================================================================= --}}
        <div id="tahap-1" class="scroll-mt-20 rounded-2xl border {{ $tahapAktif === 1 ? 'border-2 border-emerald-500 bg-emerald-50/20' : 'border-slate-200 bg-slate-50/60' }} p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl {{ $latestBuktiSurvei?->status_verifikasi === 'Disetujui' ? 'bg-emerald-600 text-white' : ($tahapAktif === 1 ? 'bg-emerald-700 text-white' : 'bg-slate-300 text-slate-600') }} font-bold text-xs shadow-sm">
                        1
                    </span>
                    <h4 class="text-sm font-bold text-slate-800">Foto Kehadiran Survei</h4>
                </div>

                @if ($latestBuktiSurvei)
                    @php
                        $badgeSurvei = match($latestBuktiSurvei->status_verifikasi) {
                            'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                        };
                    @endphp
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $badgeSurvei }}">
                        {{ $latestBuktiSurvei->status_verifikasi }}
                    </span>
                @else
                    <span class="text-[11px] text-slate-400 font-semibold">Belum Diunggah</span>
                @endif
            </div>

            {{-- Detail Bukti Survei Terakhir --}}
            @if ($latestBuktiSurvei)
                <div class="rounded-xl bg-white p-3 border border-slate-200 text-xs space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Diupload: {{ $latestBuktiSurvei->created_at->format('d M Y, H:i') }}</span>
                        <a href="{{ route('dokumen.kehadiran', $latestBuktiSurvei->id_bukti_kehadiran) }}" target="_blank" class="font-bold text-emerald-700 hover:underline">
                            Lihat Foto &rarr;
                        </a>
                    </div>
                    @if ($latestBuktiSurvei->status_verifikasi === 'Ditolak')
                        <div class="rounded-lg bg-rose-50 border border-rose-200 p-2.5 text-rose-900">
                            <span class="font-bold block text-[11px]">Alasan Penolakan Admin:</span>
                            <p class="mt-0.5">{{ $latestBuktiSurvei->alasan_penolakan ?? 'Foto tidak jelas / tidak valid.' }}</p>
                            <span class="block mt-1 font-semibold text-rose-700 text-[10px]">Silakan ambil dan unggah ulang foto kehadiran survei di bawah.</span>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Form / Status Upload Bukti Survei --}}
            @if ($pemesanan->status_pengerjaan !== 'Cancel' && (! $latestBuktiSurvei || $latestBuktiSurvei->status_verifikasi === 'Ditolak'))
                @if ($statusSurvei === 'too_early')
                    {{-- Lock Banner: Terlalu Cepat (Belum Waktunya) --}}
                    <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 space-y-2.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h5 class="text-xs sm:text-sm font-extrabold text-amber-950">
                                Aksi Terkunci: Belum Masuk Waktu Jadwal Survei
                            </h5>
                            <span class="rounded-full bg-amber-200/80 text-amber-900 border border-amber-300 px-2 py-0.5 text-[10px] font-black">
                                Terkunci
                            </span>
                        </div>
                        <p class="text-xs text-amber-900 mt-1 leading-relaxed">
                            Jadwal survei lapangan ditetapkan pada <b>{{ $tglSurveiFormat }}</b> (pukul {{ $pemesanan->jadwalPenugasan?->jam_survei ?? '09:00' }} WITA). Form bukti kehadiran baru dapat diakses pada hari H jadwal pelaksanaan.
                        </p>
                        <p class="text-[11px] text-amber-800 mt-1.5 italic bg-white/70 p-2.5 rounded-xl border border-amber-200 leading-relaxed">
                            <b>Aturan Penjadwalan:</b> Apabila survei dimajukan atas permintaan/kesepakatan pelanggan (hubungi pelanggan melalui tombol WhatsApp di atas), Admin harus memperbarui jadwal survei di web admin terlebih dahulu agar kedua tanggal pada lembar laporan resmi tercatat sama persis.
                        </p>
                    </div>
                @elseif ($statusSurvei === 'overdue')
                    {{-- Lock Banner: Jadwal Terlewat (Perlu Reschedule) --}}
                    <div class="rounded-xl border-2 border-rose-300 bg-rose-50 p-4 space-y-2.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h5 class="text-xs sm:text-sm font-extrabold text-rose-950">
                                Aksi Terkunci: Jadwal Survei Telah Terlewat (Perlu Reschedule)
                            </h5>
                            <span class="rounded-full bg-rose-200 text-rose-900 border border-rose-300 px-2 py-0.5 text-[10px] font-black">
                                Perlu Reschedule
                            </span>
                        </div>
                        <p class="text-xs text-rose-900 mt-1 leading-relaxed">
                            Jadwal survei pada <b>{{ $tglSurveiFormat }}</b> telah terlewat. Tombol pengajuan dikunci sementara demi mencegah ketidaksesuaian data laporan resmi.
                        </p>
                        <div class="mt-2 text-[11px] text-rose-800 bg-white/80 p-2.5 rounded-lg border border-rose-200 space-y-1">
                            <p class="font-bold text-rose-900">Petunjuk Teknisi:</p>
                            <ol class="list-decimal list-inside space-y-0.5 leading-relaxed">
                                <li>Hubungi pelanggan via <b>tombol WhatsApp di bagian atas</b> untuk konfirmasi jadwal survei baru.</li>
                                <li>Hubungi Admin kantor untuk memperbarui tanggal jadwal survei di web admin.</li>
                                <li>Setelah Admin memperbarui jadwal, tombol pengajuan akan otomatis terbuka kembali.</li>
                            </ol>
                        </div>
                    </div>
                @else
                    {{-- Form Aktif (Hari H Sesuai Jadwal) --}}
                    <div class="inline-flex items-center rounded-lg bg-emerald-100 text-emerald-800 px-2.5 py-1 text-[11px] font-bold">
                        <span>Hari H Pelaksanaan Survei ({{ $tglSurveiFormat }})</span>
                    </div>

                    <form action="{{ route('teknisi.pemesanan.kehadiran', $pemesanan->id_pemesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-2 border-t border-slate-200" onsubmit="showLoading(this)">
                        @csrf
                        <input type="hidden" name="jenis_kehadiran" value="Survei">

                        <label class="block text-xs font-bold text-slate-700">
                            {{ $latestBuktiSurvei ? 'Unggah Ulang Foto Kehadiran Survei (Kamera HP)' : 'Ambil Foto Kehadiran di Lokasi Survei (Kamera HP)' }}
                        </label>

                        {{-- File Input Kamera Langsung + Preview --}}
                        <div>
                            <input type="file" name="foto" accept="image/*" capture="environment" required
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer"
                                onchange="previewImage(this, 'preview-survei')">
                            <p class="text-[10px] text-slate-400 mt-1">Format: JPG/PNG, Maksimal 15 MB. Di smartphone otomatis membuka kamera.</p>
                            <div id="preview-survei" class="hidden mt-2 rounded-xl overflow-hidden max-h-48 border border-slate-200"></div>
                        </div>

                        <div>
                            <input type="text" name="catatan" placeholder="Catatan opsional kehadiran survei..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>{{ $latestBuktiSurvei ? 'Kirim Revisi Foto Survei' : 'Kirim Foto Kehadiran Survei' }}</span>
                        </button>
                    </form>
                @endif
            @elseif($latestBuktiSurvei?->status_verifikasi === 'Menunggu')
                <div class="rounded-xl bg-amber-50 p-2.5 border border-amber-200 text-xs text-amber-900 font-medium">
                    Foto kehadiran survei sedang menunggu verifikasi admin. Tahap selanjutnya akan terbuka otomatis setelah disetujui.
                </div>
            @endif
        </div>

        {{-- ========================================================================= --}}
        {{-- TAHAP 2: PENGAJUAN HASIL SURVEI & KESEPAKATAN HARGA --}}
        {{-- ========================================================================= --}}
        <div id="tahap-2" class="scroll-mt-20 rounded-2xl border {{ $tahapAktif === 2 ? 'border-2 border-emerald-500 bg-emerald-50/20' : 'border-slate-200 bg-slate-50/60' }} p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl {{ $latestSurvei?->status_verifikasi === 'Disetujui' ? 'bg-emerald-600 text-white' : ($tahapAktif === 2 ? 'bg-emerald-700 text-white' : 'bg-slate-300 text-slate-600') }} font-bold text-xs shadow-sm">
                        2
                    </span>
                    <h4 class="text-sm font-bold text-slate-800">Hasil Survei & Jadwal Pengerjaan</h4>
                </div>

                @if ($latestSurvei)
                    @php
                        $badgeHasil = match($latestSurvei->status_verifikasi) {
                            'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                        };
                    @endphp
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $badgeHasil }}">
                        {{ $latestSurvei->status_verifikasi }}
                    </span>
                @else
                    <span class="text-[11px] text-slate-400 font-semibold">Terkunci</span>
                @endif
            </div>

            @if ($latestSurvei)
                <div class="rounded-xl bg-white p-3 border border-slate-200 text-xs space-y-1.5">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-slate-400 block text-[10px]">Tgl Pengerjaan Diajukan</span>
                            <span class="font-bold text-slate-800">{{ \Carbon\Carbon::parse($latestSurvei->tgl_pengerjaan_diajukan)->format('d M Y') }} ({{ $latestSurvei->jam_pengerjaan_diajukan }})</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10px]">Harga Kesepakatan Diajukan</span>
                            <span class="font-bold text-emerald-700">Rp {{ number_format($latestSurvei->harga_diajukan, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    @if ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas')
                        <div class="mt-2 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] bg-slate-50 p-2 rounded-lg">
                            <span class="text-slate-500">Estimasi Sisa Ditagih (Setelah Potong DP 10%):</span>
                            <span class="font-extrabold text-emerald-800">Rp {{ number_format($pemesanan->hitungSisaDariPengajuan($latestSurvei->harga_diajukan), 0, ',', '.') }}</span>
                        </div>
                    @endif

                    @if ($latestSurvei->status_verifikasi === 'Ditolak')
                        <div class="rounded-lg bg-rose-50 border border-rose-200 p-2.5 text-rose-900 mt-2">
                            <span class="font-bold block text-[11px]">Alasan Penolakan Admin:</span>
                            <p class="mt-0.5">{{ $latestSurvei->alasan_penolakan ?? 'Harga atau tanggal tidak sesuai kesepakatan kantor.' }}</p>
                            <span class="block mt-1 font-semibold text-rose-700 text-[10px]">Silakan diskusikan kembali dengan pelanggan dan ajukan ulang di bawah.</span>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Form Input Hasil Survei (Hanya aktif jika bukti survei Disetujui, dan belum ada hasil atau Ditolak) --}}
            @if ($pemesanan->status_pengerjaan !== 'Cancel' && $latestBuktiSurvei?->status_verifikasi === 'Disetujui' && (! $latestSurvei || $latestSurvei->status_verifikasi === 'Ditolak'))
                <form action="{{ route('teknisi.pemesanan.hasil-survei', $pemesanan->id_pemesanan) }}" method="POST" class="space-y-3 pt-2 border-t border-slate-200" onsubmit="showLoading(this)">
                    @csrf
                    <div class="rounded-xl bg-emerald-50/80 p-2.5 border border-emerald-100 text-xs text-emerald-900">
                        <div class="flex items-center justify-between">
                            <span class="font-bold block text-[11px]">Acuan Negosiasi Pelanggan:</span>
                            <span class="text-[10px] font-extrabold px-2 py-0.5 rounded border {{ ($pemesanan->tipe_area ?? 'Indoor') === 'Outdoor' ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-emerald-100 text-emerald-800 border-emerald-300' }}">
                                {{ ($pemesanan->tipe_area ?? 'Indoor') === 'Outdoor' ? 'Area Outdoor' : 'Area Indoor' }}
                            </span>
                        </div>
                        <span class="block mt-1">Estimasi awal (sebelum DP): <b>Rp {{ number_format($pemesanan->harga_estimasi, 0, ',', '.') }}</b>. Masukkan total nominal yang disepakati dengan pelanggan saat survei di lapangan.</span>
                        @if ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas')
                            <div class="mt-2 pt-2 border-t border-emerald-200/80 text-[11px] space-y-1">
                                <div class="flex items-center justify-between font-semibold">
                                    <span>DP 10% Terverifikasi Kantor:</span>
                                    <span class="text-emerald-800 font-bold">Rp {{ number_format($pemesanan->nominal_dp, 0, ',', '.') }} (Lunas)</span>
                                </div>
                                <p class="text-[10px] text-emerald-800 leading-tight">
                                    * Catatan: Acuan harga negosiasi tetap menggunakan estimasi awal (Rp {{ number_format($pemesanan->harga_estimasi, 0, ',', '.') }}). Setelah harga total disetujui, pelanggan hanya perlu membayar sisanya (Total Kesepakatan – DP).
                                </p>
                            </div>
                        @endif
                    </div>

                    @php
                        $rawTgl = old('tgl_pengerjaan_diajukan', $latestSurvei?->tgl_pengerjaan_diajukan ?: date('Y-m-d', strtotime('+1 day')));
                        try {
                            $defaultTglCarbon = \Carbon\Carbon::parse($rawTgl);
                        } catch (\Exception $e) {
                            $defaultTglCarbon = \Carbon\Carbon::now()->addDay();
                            $rawTgl = $defaultTglCarbon->format('Y-m-d');
                        }

                        $rawJam = old('jam_pengerjaan_diajukan', $latestSurvei?->jam_pengerjaan_diajukan ?: '09:00');
                        $parts = explode(':', $rawJam);
                        $defaultHour = str_pad($parts[0] ?? '09', 2, '0', STR_PAD_LEFT);
                        $defaultMinute = str_pad($parts[1] ?? '00', 2, '0', STR_PAD_LEFT);
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        {{-- Custom Date Picker --}}
                        <div class="relative" id="tgl_pengerjaan_container">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                Tgl Pengerjaan <span class="text-rose-500">*</span>
                            </label>

                            <button type="button" id="tgl_pengerjaan_trigger"
                                    class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-900 shadow-sm hover:border-emerald-500 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition text-left">
                                <span id="display_tgl_pengerjaan_btn" class="font-extrabold text-slate-900 text-xs truncate mr-1">
                                    {{ $defaultTglCarbon->translatedFormat('l, d F Y') }}
                                </span>
                                <span class="flex-shrink-0 flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2 py-1 rounded-lg transition">
                                    <span>Pilih Tanggal</span>
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </button>

                            {{-- Hidden Input untuk backend --}}
                            <input type="hidden" name="tgl_pengerjaan_diajukan" id="tgl_pengerjaan_diajukan" value="{{ $rawTgl }}">

                            {{-- Popover Kalender Kustom --}}
                            <div id="tgl_pengerjaan_popover" class="hidden absolute left-0 right-0 sm:right-auto sm:w-80 z-40 mt-1.5 rounded-2xl border border-slate-200 bg-white p-3.5 shadow-2xl">
                                <div class="flex items-center justify-between pb-2 border-b border-slate-100 mb-2">
                                    <button type="button" id="btn_prev_month_teknisi" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                                    </button>
                                    <span id="calendar_month_year_teknisi" class="text-xs font-bold text-slate-800">
                                        {{ $defaultTglCarbon->translatedFormat('F Y') }}
                                    </span>
                                    <button type="button" id="btn_next_month_teknisi" class="p-1 rounded-lg hover:bg-slate-100 text-slate-600 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </button>
                                </div>

                                <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-slate-400 mb-1">
                                    <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
                                </div>

                                <div id="calendar_days_grid_teknisi" class="grid grid-cols-7 gap-1 text-center">
                                    {{-- Generated by JS --}}
                                </div>

                                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between">
                                    <span id="calendar_selected_preview_teknisi" class="text-[11px] font-bold text-emerald-700 truncate pr-1">
                                        {{ $defaultTglCarbon->translatedFormat('d M Y') }}
                                    </span>
                                    <button type="button" id="btn_confirm_tgl_teknisi"
                                            class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-lg shadow-sm transition">
                                        Selesai
                                    </button>
                                </div>
                            </div>

                            @error('tgl_pengerjaan_diajukan')
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Custom Time Picker (24 Jam WITA) --}}
                        <div class="relative" id="jam_pengerjaan_container">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                Jam Pengerjaan <span class="text-rose-500">*</span>
                            </label>

                            <button type="button" id="jam_pengerjaan_trigger"
                                    class="w-full flex items-center justify-between rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-900 shadow-sm hover:border-emerald-500 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none transition text-left">
                                <span id="display_jam_pengerjaan_btn" class="font-extrabold text-slate-900 text-xs">
                                    {{ $defaultHour }}:{{ $defaultMinute }} WITA
                                </span>
                                <span class="flex-shrink-0 flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2 py-1 rounded-lg transition">
                                    <span>Pilih Jam</span>
                                    <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </span>
                            </button>

                            {{-- Hidden Input untuk backend --}}
                            <input type="hidden" name="jam_pengerjaan_diajukan" id="jam_pengerjaan_diajukan" value="{{ $defaultHour }}:{{ $defaultMinute }}">

                            {{-- Popover Dropdown Scrollable Time Picker --}}
                            <div id="jam_pengerjaan_popover" class="hidden absolute left-0 right-0 sm:left-auto sm:right-0 sm:w-72 z-40 mt-1.5 rounded-2xl border border-slate-200 bg-white p-3 shadow-2xl">
                                <div class="flex items-center justify-between pb-2 border-b border-slate-100 mb-2">
                                    <div>
                                        <span class="text-[11px] font-bold text-slate-800 block">
                                            Gulir / Pilih Waktu (24 Jam)
                                        </span>
                                        <span id="teknisi_slot_summary_badge" class="text-[9px] font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded">
                                            Semua Jam Tersedia
                                        </span>
                                    </div>
                                    <span class="text-[10px] font-black text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-md">WITA</span>
                                </div>

                                <div class="grid grid-cols-2 gap-2.5 text-center">
                                    {{-- Kolom Scroll Jam --}}
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Jam</span>
                                        <div id="teknisi_scroll_jam" class="h-44 overflow-y-auto space-y-1 p-1 bg-slate-50/70 rounded-xl border border-slate-100 scroll-smooth">
                                            @for ($h = 6; $h <= 22; $h++)
                                                @php $hVal = sprintf('%02d', $h); @endphp
                                                <button type="button" data-hour="{{ $hVal }}"
                                                        class="teknisi-hour-opt w-full py-1.5 px-2 text-xs font-bold rounded-lg transition flex items-center justify-between {{ $defaultHour === $hVal ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-200/80' }}">
                                                    <span>{{ $hVal }}:00</span>
                                                    <span class="teknisi-hour-badge text-[9px] font-black hidden"></span>
                                                </button>
                                            @endfor
                                        </div>
                                    </div>

                                    {{-- Kolom Scroll Menit --}}
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Menit</span>
                                        <div id="teknisi_scroll_menit" class="h-44 overflow-y-auto space-y-1 p-1 bg-slate-50/70 rounded-xl border border-slate-100 scroll-smooth">
                                            @foreach (['00', '05', '10', '15', '20', '25', '30', '35', '40', '45', '50', '55'] as $mVal)
                                                <button type="button" data-minute="{{ $mVal }}"
                                                        class="teknisi-minute-opt w-full py-1 text-xs font-bold rounded-lg transition {{ $defaultMinute === $mVal ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-700 hover:bg-slate-200/80' }}">
                                                    :{{ $mVal }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                {{-- Box Keterangan Jadwal Terisi --}}
                                <div id="teknisi_booked_info_box" class="hidden my-2 p-2 rounded-xl bg-amber-50 border border-amber-200 text-[10px] text-amber-950 leading-tight space-y-0.5 text-left">
                                    <div class="font-bold text-amber-900">Jadwal Lain Teknisi Hari Ini:</div>
                                    <div id="teknisi_booked_info_content" class="text-[10px] text-amber-800"></div>
                                </div>

                                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between">
                                    <div class="text-[11px] text-slate-500">
                                        Terpilih: <strong id="teknisi_popover_preview_time" class="text-emerald-700 font-extrabold">{{ $defaultHour }}:{{ $defaultMinute }} WITA</strong>
                                    </div>
                                    <button type="button" id="btn_confirm_jam_teknisi"
                                            class="px-3 py-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold rounded-lg shadow-sm transition">
                                        Selesai
                                    </button>
                                </div>
                            </div>

                            @error('jam_pengerjaan_diajukan')
                                <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">
                            Harga Kesepakatan Final (Rp) *
                            <span class="text-slate-400 font-normal">(Total keseluruhan sebelum dipotong DP)</span>
                        </label>
                        <input type="number" name="harga_diajukan" id="harga_diajukan_input" step="10000" min="10000" required
                            value="{{ old('harga_diajukan', $latestSurvei?->harga_diajukan ?? $pemesanan->harga_estimasi) }}"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm font-bold text-emerald-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @if ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas')
                            <div class="mt-2 p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1.5">
                                <div class="flex items-center justify-between gap-2 text-slate-500 text-[11px]">
                                    <span>Nominal DP 10% Terbayar (BCA):</span>
                                    <span class="font-bold text-emerald-700 whitespace-nowrap shrink-0 text-right">-Rp {{ number_format($pemesanan->nominal_dp, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2 font-bold text-slate-800 text-[11px] pt-1 border-t border-slate-200/70">
                                    <span>Estimasi Sisa yang Akan Ditagih:</span>
                                    <span id="preview_sisa_tagihan" class="text-xs font-black text-emerald-800 whitespace-nowrap shrink-0 text-right">
                                        Rp {{ number_format($pemesanan->hitungSisaDariPengajuan(old('harga_diajukan', $latestSurvei?->harga_diajukan ?? $pemesanan->harga_estimasi)), 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <input type="text" name="catatan_survei" placeholder="Catatan kesepakatan teknis (opsional)..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
                    </div>

                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                        <span>{{ $latestSurvei ? 'Kirim Revisi Hasil Survei & Harga' : 'Ajukan Hasil Survei & Harga Kesepakatan' }}</span>
                    </button>
                </form>
            @elseif($latestSurvei?->status_verifikasi === 'Menunggu')
                <div class="rounded-xl bg-amber-50 p-2.5 border border-amber-200 text-xs text-amber-900 font-medium">
                    Pengajuan hasil survei dan jadwal pengerjaan sedang menunggu persetujuan admin.
                </div>
            @endif
        </div>

        {{-- ========================================================================= --}}
        {{-- TAHAP 3: MULAI PENGERJAAN (FOTO KEHADIRAN PENGERJAAN) --}}
        {{-- ========================================================================= --}}
        <div id="tahap-3" class="scroll-mt-20 rounded-2xl border {{ $tahapAktif === 3 ? 'border-2 border-emerald-500 bg-emerald-50/20' : 'border-slate-200 bg-slate-50/60' }} p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl {{ $latestBuktiPengerjaan?->status_verifikasi === 'Disetujui' || $pemesanan->status_pengerjaan === 'On-Going' ? 'bg-emerald-600 text-white' : ($tahapAktif === 3 ? 'bg-emerald-700 text-white' : 'bg-slate-300 text-slate-600') }} font-bold text-xs shadow-sm">
                        3
                    </span>
                    <h4 class="text-sm font-bold text-slate-800">Mulai Pengerjaan (Treatment)</h4>
                </div>

                @if ($latestBuktiPengerjaan)
                    @php
                        $badgeKerja = match($latestBuktiPengerjaan->status_verifikasi) {
                            'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                        };
                    @endphp
                    <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-bold {{ $badgeKerja }}">
                        {{ $latestBuktiPengerjaan->status_verifikasi }}
                    </span>
                @else
                    <span class="text-[11px] text-slate-400 font-semibold">Terkunci</span>
                @endif
            </div>

            @if ($latestBuktiPengerjaan)
                <div class="rounded-xl bg-white p-3 border border-slate-200 text-xs space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Diupload: {{ $latestBuktiPengerjaan->created_at->format('d M Y, H:i') }}</span>
                        <a href="{{ route('dokumen.kehadiran', $latestBuktiPengerjaan->id_bukti_kehadiran) }}" target="_blank" class="font-bold text-emerald-700 hover:underline">
                            Lihat Foto Pengerjaan &rarr;
                        </a>
                    </div>
                    @if ($latestBuktiPengerjaan->status_verifikasi === 'Ditolak')
                        <div class="rounded-lg bg-rose-50 border border-rose-200 p-2.5 text-rose-900">
                            <span class="font-bold block text-[11px]">Alasan Penolakan Admin:</span>
                            <p class="mt-0.5">{{ $latestBuktiPengerjaan->alasan_penolakan ?? 'Foto kehadiran pengerjaan ditolak admin.' }}</p>
                            <span class="block mt-1 font-semibold text-rose-700 text-[10px]">Silakan unggah ulang foto di lokasi pengerjaan.</span>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Form / Status Upload Bukti Pengerjaan --}}
            @if ($pemesanan->status_pengerjaan !== 'Cancel' && $latestSurvei?->status_verifikasi === 'Disetujui' && (! $latestBuktiPengerjaan || $latestBuktiPengerjaan->status_verifikasi === 'Ditolak'))
                @php
                    $statusService = app(\App\Services\PemesananStatusService::class);
                    $bentrokTeknisiKerja = null;
                    if ($pemesanan->jadwalPenugasan?->id_teknisi && $pemesanan->jadwalPenugasan?->tgl_pengerjaan && $pemesanan->jadwalPenugasan?->jam_pengerjaan) {
                        $bentrokTeknisiKerja = $statusService->cekBentrokJadwalTeknisi(
                            $pemesanan->jadwalPenugasan->id_teknisi,
                            (string) $pemesanan->jadwalPenugasan->tgl_pengerjaan,
                            (string) $pemesanan->jadwalPenugasan->jam_pengerjaan,
                            $pemesanan->id_pemesanan
                        );
                    }
                @endphp
                @if ($bentrokTeknisiKerja)
                    <div class="rounded-xl border border-rose-300 bg-rose-50 p-3.5 space-y-1 text-xs text-rose-950">
                        <div class="flex items-center gap-1.5 font-bold text-rose-800">
                            <span class="rounded-full bg-rose-200 text-rose-900 border border-rose-300 px-2 py-0.5 text-[10px] font-black">
                                Jadwal Bertabrakan
                            </span>
                            <span>Peringatan Waktu Bersamaan!</span>
                        </div>
                        <p class="text-[11px] text-rose-900 leading-relaxed">
                            Anda memiliki tugas pengerjaan lain pada waktu yang sama di pesanan <b>{{ $bentrokTeknisiKerja->pemesanan?->kode_pemesanan ?? '#'.$bentrokTeknisiKerja->id_pemesanan }}</b>. Harap hubungi Admin untuk melakukan penyesuaian jadwal.
                        </p>
                    </div>
                @endif
                @if ($statusKerja === 'too_early')
                    {{-- Lock Banner: Belum Masuk Waktu Treatment --}}
                    <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 space-y-2.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h5 class="text-xs sm:text-sm font-extrabold text-amber-950">
                                Aksi Terkunci: Belum Masuk Waktu Jadwal Treatment
                            </h5>
                            <span class="rounded-full bg-amber-200/80 text-amber-900 border border-amber-300 px-2 py-0.5 text-[10px] font-black">
                                Terkunci
                            </span>
                        </div>
                        <p class="text-xs text-amber-900 mt-1 leading-relaxed">
                            Jadwal pengerjaan ditetapkan pada <b>{{ $tglKerjaFormat }}</b> (pukul {{ $pemesanan->jadwalPenugasan?->jam_pengerjaan ?? '10:00' }} WITA). Form mulai pengerjaan baru aktif pada hari H jadwal tersebut.
                        </p>
                        <p class="text-[11px] text-amber-800 mt-1.5 italic bg-white/70 p-2.5 rounded-xl border border-amber-200 leading-relaxed">
                            <b>Aturan Penjadwalan:</b> Apabila treatment dimajukan atas kesepakatan pelanggan (hubungi pelanggan melalui tombol WhatsApp di atas), Admin harus memperbarui tanggal jadwal pengerjaan di web admin terlebih dahulu agar kedua tanggal di laporan resmi sinkron.
                        </p>
                    </div>
                @elseif ($statusKerja === 'overdue')
                    {{-- Lock Banner: Jadwal Pengerjaan Terlewat (Perlu Reschedule) --}}
                    <div class="rounded-xl border-2 border-rose-300 bg-rose-50 p-4 space-y-2.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h5 class="text-xs sm:text-sm font-extrabold text-rose-950">
                                Aksi Terkunci: Jadwal Pengerjaan Telah Terlewat (Perlu Reschedule)
                            </h5>
                            <span class="rounded-full bg-rose-200 text-rose-900 border border-rose-300 px-2.5 py-0.5 text-[10px] font-black">
                                Perlu Reschedule
                            </span>
                        </div>
                        <p class="text-xs text-rose-900 mt-1 leading-relaxed">
                            Jadwal pengerjaan pada <b>{{ $tglKerjaFormat }}</b> telah terlewat dan pekerjaan belum dimulai. Form dikunci sementara agar tanggal treatment pada lembar laporan resmi tidak menyimpang.
                        </p>
                        <div class="mt-2 text-[11px] text-rose-800 bg-white/80 p-2.5 rounded-lg border border-rose-200 space-y-1">
                            <p class="font-bold text-rose-900">Petunjuk Teknisi:</p>
                            <ol class="list-decimal list-inside space-y-0.5 leading-relaxed">
                                <li>Hubungi pelanggan via <b>tombol WhatsApp di bagian atas</b> untuk konfirmasi tanggal pelaksanaan baru.</li>
                                <li>Hubungi Admin kantor untuk memperbarui jadwal pengerjaan di web admin.</li>
                                <li>Setelah Admin memperbarui jadwal, tombol mulai pengerjaan akan otomatis aktif kembali.</li>
                            </ol>
                        </div>
                    </div>
                @else
                    {{-- Form Aktif (Hari H Sesuai Jadwal) --}}
                    <div class="inline-flex items-center rounded-lg bg-emerald-100 text-emerald-800 px-2.5 py-1 text-[11px] font-bold">
                        <span>Hari H Pelaksanaan Treatment ({{ $tglKerjaFormat }})</span>
                    </div>

                    <form action="{{ route('teknisi.pemesanan.kehadiran', $pemesanan->id_pemesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-2 border-t border-slate-200" onsubmit="showLoading(this)">
                        @csrf
                        <input type="hidden" name="jenis_kehadiran" value="Pengerjaan">

                        <label class="block text-xs font-bold text-slate-700">
                            Foto Kehadiran Saat Mulai Bekerja (Kamera HP) *
                        </label>

                        <div>
                            <input type="file" name="foto" accept="image/*" capture="environment" required
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer"
                                onchange="previewImage(this, 'preview-pengerjaan')">
                            <p class="text-[10px] text-slate-400 mt-1">Setelah disetujui admin, status pesanan otomatis berubah menjadi <b>On-Going</b>.</p>
                            <div id="preview-pengerjaan" class="hidden mt-2 rounded-xl overflow-hidden max-h-48 border border-slate-200"></div>
                        </div>

                        <div>
                            <input type="text" name="catatan" placeholder="Catatan mulai pengerjaan..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-sky-700 hover:bg-sky-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>{{ $latestBuktiPengerjaan ? 'Kirim Revisi Foto Pengerjaan' : 'Kirim Foto Mulai Pengerjaan' }}</span>
                        </button>
                    </form>
                @endif
            @elseif($latestBuktiPengerjaan?->status_verifikasi === 'Menunggu')
                <div class="rounded-xl bg-amber-50 p-2.5 border border-amber-200 text-xs text-amber-900 font-medium">
                    Bukti kehadiran pengerjaan sedang menunggu persetujuan admin. Status akan otomatis menjadi <b>On-Going</b> saat disetujui.
                </div>
            @elseif(! $latestSurvei || $latestSurvei->status_verifikasi !== 'Disetujui')
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-500">
                    Tahap ini terkunci. Selesaikan tahap survei dan pengajuan hasil survei terlebih dahulu.
                </div>
            @endif
        </div>

        {{-- ========================================================================= --}}
        {{-- TAHAP 4: SELESAI PENGERJAAN (WORK ORDER & BUKTI BAYAR TERPISAH) --}}
        {{-- ========================================================================= --}}
        <div id="tahap-4" class="scroll-mt-20 rounded-2xl border {{ $tahapAktif === 4 ? 'border-2 border-emerald-500 bg-emerald-50/20' : 'border-slate-200 bg-slate-50/60' }} p-4 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl {{ ($latestWo?->status_verifikasi === 'Disetujui' && $latestBuktiBayar?->status_verifikasi === 'Disetujui') ? 'bg-emerald-600 text-white' : ($tahapAktif === 4 ? 'bg-emerald-700 text-white' : 'bg-slate-300 text-slate-600') }} font-bold text-xs shadow-sm">
                        4
                    </span>
                    <h4 class="text-sm font-bold text-slate-800">Selesai Kerja: WO & Bukti Bayar</h4>
                </div>
                @if ($pemesanan->isPengerjaanLocked() || $tahapAktif < 4)
                    <span class="text-[11px] text-slate-400 font-semibold">Terkunci</span>
                @else
                    <span class="text-[11px] text-slate-500 font-semibold">After Treatment</span>
                @endif
            </div>

            <p class="text-xs text-slate-500">Unggah dokumen Work Order (WO) dan bukti pembayaran secara terpisah. Verifikasi dilakukan mandiri untuk masing-masing dokumen.</p>

            {{-- Alert / Lock Banner di Tahap 4 jika belum memenuhi syarat urutan alur --}}
            @if (! $latestBuktiSurvei || $latestBuktiSurvei->status_verifikasi !== 'Disetujui')
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-500">
                    Tahap ini terkunci. Unggah foto kehadiran survei (Tahap 1) dan tunggu verifikasi admin terlebih dahulu.
                </div>
            @elseif (! $latestSurvei || $latestSurvei->status_verifikasi !== 'Disetujui')
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs text-slate-500">
                    Tahap ini terkunci. Selesaikan tahap survei dan pengajuan hasil survei (Tahap 2) terlebih dahulu.
                </div>
            @elseif ($statusKerja === 'too_early')
                <div class="rounded-xl border border-amber-300 bg-amber-50 p-4 space-y-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h5 class="text-xs sm:text-sm font-extrabold text-amber-950">
                            Tahap Terkunci: Belum Masuk Waktu Jadwal Treatment
                        </h5>
                        <span class="rounded-full bg-amber-200/80 text-amber-900 border border-amber-300 px-2 py-0.5 text-[10px] font-black">
                            Terkunci
                        </span>
                    </div>
                    <p class="text-xs text-amber-900 mt-1 leading-relaxed">
                        Dokumen Work Order (WO) dan bukti pembayaran terkunci karena jadwal pengerjaan ditetapkan pada <b>{{ $tglKerjaFormat }}</b>. Form baru terbuka setelah tahap pengerjaan dimulai pada hari H jadwal tersebut.
                    </p>
                </div>
            @elseif ($statusKerja === 'overdue')
                <div class="rounded-2xl border-2 border-rose-300 bg-rose-50 p-4 space-y-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h5 class="text-xs sm:text-sm font-extrabold text-rose-950">
                            Tahap Terkunci: Jadwal Pengerjaan Telah Terlewat (Perlu Sinkronisasi Jadwal)
                        </h5>
                        <span class="rounded-full bg-rose-200 text-rose-900 border border-rose-300 px-2.5 py-0.5 text-[10px] font-black">
                            Terkunci
                        </span>
                    </div>
                    <p class="text-xs text-rose-900 mt-1 leading-relaxed">
                        Jadwal pengerjaan tercatat adalah <b>{{ $tglKerjaFormat }}</b>, sedangkan hari ini adalah <b>{{ \Carbon\Carbon::today()->locale('id')->translatedFormat('l, d F Y') }}</b>. 
                        Agar kedua tanggal pada lembar laporan resmi sinkron, form pengunggahan dokumen terkunci.
                    </p>
                    <p class="text-[11px] text-rose-800 mt-1.5 italic bg-white/80 p-2 rounded-lg border border-rose-200">
                        Harap minta Admin kantor untuk memperbarui/menyamakan jadwal pengerjaan di web admin ke hari ini terlebih dahulu agar tombol WO & Pembayaran aktif kembali.
                    </p>
                </div>
            @elseif (! $latestBuktiPengerjaan)
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                    Form Work Order dan Bukti Pembayaran terkunci. Silakan unggah foto kehadiran saat mulai bekerja pada Tahap 3 di atas terlebih dahulu.
                </div>
            @endif

            {{-- Sub-bagian 4A: Work Order (WO) --}}
            <div class="rounded-2xl bg-white p-3.5 border border-slate-200 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800">
                        Dokumen Work Order (WO)
                    </span>
                    @if ($latestWo)
                        @php
                            $badgeWo = match($latestWo->status_verifikasi) {
                                'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                                default => 'bg-amber-100 text-amber-800 border-amber-200',
                            };
                        @endphp
                        <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold {{ $badgeWo }}">
                            {{ $latestWo->status_verifikasi }}
                        </span>
                    @else
                        <span class="text-[10px] text-slate-400 font-semibold">Belum Diunggah</span>
                    @endif
                </div>

                @if ($latestWo)
                    <div class="text-xs space-y-1 bg-slate-50 p-2 rounded-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Diupload: {{ $latestWo->created_at->format('d M Y, H:i') }}</span>
                            <a href="{{ route('dokumen.wo', $latestWo->id_wo) }}" target="_blank" class="font-bold text-emerald-700 hover:underline">
                                Unduh/Buka File WO &rarr;
                            </a>
                        </div>
                        @if ($latestWo->status_verifikasi === 'Ditolak')
                            <div class="rounded-lg bg-rose-50 border border-rose-200 p-2 text-rose-900 mt-1">
                                <span class="font-bold block text-[10px]">Alasan Penolakan WO:</span>
                                <p class="text-[11px]">{{ $latestWo->alasan_penolakan ?? 'Dokumen WO belum ditandatangani atau tidak lengkap.' }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Form Upload WO (Hanya aktif jika seluruh tahap sebelumnya telah selesai/disetujui) --}}
                @if ($pemesanan->isTahapSelesaiKerjaUnlocked() && (! $latestWo || $latestWo->status_verifikasi === 'Ditolak'))
                    <form action="{{ route('teknisi.pemesanan.wo', $pemesanan->id_pemesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2 pt-1" onsubmit="showLoading(this)">
                        @csrf
                        <input type="file" name="file_wo" accept=".pdf,image/*" capture="environment" required
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer">
                        <input type="text" name="catatan" placeholder="Catatan dokumen WO (opsional)..."
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>{{ $latestWo ? 'Unggah Ulang File WO' : 'Unggah Dokumen WO' }}</span>
                        </button>
                    </form>
                @elseif($latestWo?->status_verifikasi === 'Menunggu')
                    <p class="text-[11px] text-amber-800 bg-amber-50 p-2 rounded-xl">Dokumen WO sedang menunggu verifikasi admin.</p>
                @elseif(! $latestWo)
                    <p class="text-[11px] text-slate-400 italic">Form dokumen WO terkunci.</p>
                @endif
            </div>

            {{-- Sub-bagian 4B: Bukti Pembayaran (Cash / Transfer) --}}
            <div class="rounded-2xl bg-white p-3.5 border border-slate-200 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-800">
                        Bukti Pembayaran Pelanggan
                    </span>
                    @if ($latestBuktiBayar)
                        @php
                            $badgeBayar = match($latestBuktiBayar->status_verifikasi) {
                                'Disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'Ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                                default => 'bg-amber-100 text-amber-800 border-amber-200',
                            };
                        @endphp
                        <span class="rounded-full border px-2.5 py-0.5 text-[10px] font-bold {{ $badgeBayar }}">
                            {{ $latestBuktiBayar->status_verifikasi }}
                        </span>
                    @else
                        <span class="text-[10px] text-slate-400 font-semibold">Belum Diunggah</span>
                    @endif
                </div>

                {{-- Panduan Tagihan Pelunasan untuk Teknisi --}}
                @if ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas')
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 text-xs space-y-2.5">
                        <div class="flex flex-col items-center justify-center text-center gap-1.5 border-b border-emerald-200/80 pb-2.5">
                            <span class="font-bold text-xs text-emerald-950">Rincian Penagihan Pelunasan Lapangan</span>
                            <span class="inline-flex items-center justify-center px-3.5 py-0.5 rounded-full bg-white text-emerald-800 text-[10px] font-bold border border-emerald-200 shadow-2xs tracking-wide whitespace-nowrap">
                                DP 10% Terbayar
                            </span>
                        </div>
                        <div class="space-y-1.5 pt-0.5">
                            <div class="flex items-center justify-between gap-3 text-slate-600 text-xs">
                                <span>Total Harga Final (Acuan):</span>
                                <span class="font-bold text-slate-800 whitespace-nowrap shrink-0 text-right">Rp {{ number_format($pemesanan->harga_final ?? $pemesanan->harga_estimasi, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 text-emerald-700 text-xs">
                                <span>Potongan DP 10% (Transfer BCA):</span>
                                <span class="font-bold whitespace-nowrap shrink-0 text-right">-Rp {{ number_format($pemesanan->nominal_dp, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex items-center justify-between gap-3 font-extrabold text-xs text-emerald-950 pt-2 border-t border-emerald-200/80">
                                <span>Sisa yang Wajib Ditagih:</span>
                                <span class="text-sm font-black text-emerald-800 whitespace-nowrap shrink-0 text-right">Rp {{ number_format($pemesanan->sisa_pelunasan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($latestBuktiBayar)
                    <div class="text-xs space-y-1 bg-slate-50 p-2 rounded-xl">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700">Metode: <b>{{ $latestBuktiBayar->metode_pembayaran }}</b> ({{ $latestBuktiBayar->created_at->format('d M Y, H:i') }})</span>
                            <a href="{{ route('dokumen.pembayaran', $latestBuktiBayar->id_bukti_pembayaran) }}" target="_blank" class="font-bold text-emerald-700 hover:underline">
                                Lihat Bukti &rarr;
                            </a>
                        </div>
                        @if ($latestBuktiBayar->status_verifikasi === 'Ditolak')
                            <div class="rounded-lg bg-rose-50 border border-rose-200 p-2 text-rose-900 mt-1">
                                <span class="font-bold block text-[10px]">Alasan Penolakan Pembayaran:</span>
                                <p class="text-[11px]">{{ $latestBuktiBayar->alasan_penolakan ?? 'Nominal tidak sesuai atau bukti transfer tidak valid.' }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Form Upload Bukti Pembayaran (Hanya aktif jika seluruh tahap sebelumnya telah selesai/disetujui) --}}
                @if ($pemesanan->isTahapSelesaiKerjaUnlocked() && (! $latestBuktiBayar || $latestBuktiBayar->status_verifikasi === 'Ditolak'))
                    <form action="{{ route('teknisi.pemesanan.pembayaran', $pemesanan->id_pemesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2.5 pt-1" onsubmit="showLoading(this)">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Metode Pembayaran *</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="metode_pembayaran" value="Cash" checked class="text-emerald-600 focus:ring-emerald-500">
                                    <span class="text-xs font-bold text-slate-800">Cash (Tunai)</span>
                                </label>
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50">
                                    <input type="radio" name="metode_pembayaran" value="Transfer" class="text-emerald-600 focus:ring-emerald-500">
                                    <span class="text-xs font-bold text-slate-800">Transfer Bank</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Foto Bukti / Kwitansi *</label>
                            <input type="file" name="file_bukti" accept="image/*,.pdf" capture="environment" required
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-100 file:text-emerald-800 hover:file:bg-emerald-200 cursor-pointer"
                                onchange="previewImage(this, 'preview-bayar')">
                            <div id="preview-bayar" class="hidden mt-2 rounded-xl overflow-hidden max-h-48 border border-slate-200"></div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Catatan Pembayaran</label>
                            <input type="text" name="catatan" placeholder="Catatan pembayaran (opsional)..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 transition">
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs shadow-md transition flex items-center justify-center gap-2">
                            <span>{{ $latestBuktiBayar ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran' }}</span>
                        </button>
                    </form>
                @elseif($latestBuktiBayar?->status_verifikasi === 'Menunggu')
                    <p class="text-[11px] text-amber-800 bg-amber-50 p-2 rounded-xl">Bukti pembayaran sedang diverifikasi admin.</p>
                @elseif(! $latestBuktiBayar)
                    <p class="text-[11px] text-slate-400 italic">Form bukti pembayaran terkunci.</p>
                @endif
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- TAHAP 5: PEKERJAAN SELESAI TOTAL (DONE & LUNAS) --}}
        {{-- ========================================================================= --}}
        <div class="rounded-2xl border {{ $pemesanan->status_pengerjaan === 'Done' ? 'border-2 border-emerald-500 bg-emerald-50/20' : 'border-slate-200 bg-slate-50/60' }} p-4 space-y-3">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl {{ $pemesanan->status_pengerjaan === 'Done' ? 'bg-emerald-600 text-white' : ($tahapAktif === 5 ? 'bg-emerald-700 text-white' : 'bg-slate-300 text-slate-600') }} font-bold text-xs shadow-sm">
                        5
                    </span>
                    <h4 class="text-sm font-bold text-slate-800">Pekerjaan Selesai & Lunas</h4>
                </div>
                @if ($pemesanan->status_pengerjaan === 'Done')
                    <span class="rounded-full border border-emerald-200 bg-emerald-100 text-emerald-800 px-2.5 py-0.5 text-[11px] font-bold">
                        Selesai
                    </span>
                @else
                    <span class="text-[11px] text-slate-400 font-semibold">Terkunci</span>
                @endif
            </div>
            <p class="text-xs text-slate-500">
                Otomatis aktif ketika <b>Dokumen WO</b> dan <b>Bukti Pembayaran</b> keduanya telah disetujui admin.
            </p>

            @if ($pemesanan->status_pengerjaan === 'Done')
                <div class="mt-3 rounded-2xl bg-white p-3.5 border border-emerald-200 space-y-1.5 text-xs">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-emerald-800">Status Pekerjaan: DONE (SELESAI)</span>
                        <span class="rounded-full bg-emerald-100 text-emerald-800 px-3 py-0.5">LUNAS</span>
                    </div>
                    <p class="text-slate-500">Selesai pada: {{ $pemesanan->tgl_selesai ? \Carbon\Carbon::parse($pemesanan->tgl_selesai)->format('d M Y, H:i') : '-' }}</p>
                    <p class="text-slate-700">Harga Final: <b>Rp {{ number_format($pemesanan->harga_final ?? $pemesanan->harga_estimasi, 0, ',', '.') }}</b></p>
                    <div class="pt-2 flex items-center gap-2">
                        @if ($latestWo)
                            <a href="{{ route('dokumen.wo', $latestWo->id_wo) }}" target="_blank" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-3 py-1.5 font-bold text-slate-800 transition">
                                Dokumen WO
                            </a>
                        @endif
                        @if ($latestBuktiBayar)
                            <a href="{{ route('dokumen.pembayaran', $latestBuktiBayar->id_bukti_pembayaran) }}" target="_blank" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-3 py-1.5 font-bold text-slate-800 transition">
                                Bukti Bayar
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    function previewImage(input, containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        container.innerHTML = '';
        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'w-full h-auto object-cover max-h-48 rounded-xl';
                    container.appendChild(img);
                    container.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                container.classList.add('hidden');
            }
        } else {
            container.classList.add('hidden');
        }
    }

    function showLoading(form) {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-75', 'cursor-not-allowed', 'flex', 'items-center', 'justify-center', 'gap-2');
            btn.innerHTML = `<svg class="animate-spin h-4 w-4 text-white shrink-0" width="16" height="16" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg><span>Mengunggah & Memproses...</span>`;
        }
    }

    // Script Popover Date & Time Picker untuk Pengajuan Hasil Survei Teknisi
    document.addEventListener('DOMContentLoaded', function () {
        const tglContainer = document.getElementById('tgl_pengerjaan_container');
        const tglTrigger = document.getElementById('tgl_pengerjaan_trigger');
        const tglPopover = document.getElementById('tgl_pengerjaan_popover');
        const hiddenTgl = document.getElementById('tgl_pengerjaan_diajukan');
        const displayTglBtn = document.getElementById('display_tgl_pengerjaan_btn');
        const calMonthYear = document.getElementById('calendar_month_year_teknisi');
        const calDaysGrid = document.getElementById('calendar_days_grid_teknisi');
        const calSelectedPreview = document.getElementById('calendar_selected_preview_teknisi');
        const btnPrevMonth = document.getElementById('btn_prev_month_teknisi');
        const btnNextMonth = document.getElementById('btn_next_month_teknisi');
        const btnConfirmTgl = document.getElementById('btn_confirm_tgl_teknisi');

        const jamContainer = document.getElementById('jam_pengerjaan_container');
        const jamTrigger = document.getElementById('jam_pengerjaan_trigger');
        const jamPopover = document.getElementById('jam_pengerjaan_popover');
        const hiddenJam = document.getElementById('jam_pengerjaan_diajukan');
        const displayJamBtn = document.getElementById('display_jam_pengerjaan_btn');
        const jamPreviewText = document.getElementById('teknisi_popover_preview_time');
        const btnConfirmJam = document.getElementById('btn_confirm_jam_teknisi');

        const indoMonths = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        const indoDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        if (tglTrigger && tglPopover) {
            let initialVal = hiddenTgl ? hiddenTgl.value : '';
            let selectedDate = initialVal ? new Date(initialVal + 'T00:00:00') : new Date();
            if (isNaN(selectedDate.getTime())) {
                selectedDate = new Date();
                selectedDate.setDate(selectedDate.getDate() + 1);
            }
            selectedDate.setHours(0, 0, 0, 0);

            let viewDate = new Date(selectedDate);
            const todayObj = new Date();
            todayObj.setHours(0, 0, 0, 0);

            function formatDateString(d) {
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, '0');
                const day = String(d.getDate()).padStart(2, '0');
                return `${y}-${m}-${day}`;
            }

            function formatDisplayDate(d) {
                return `${indoDays[d.getDay()]}, ${d.getDate()} ${indoMonths[d.getMonth()]} ${d.getFullYear()}`;
            }

            function renderCalendar() {
                if (!calMonthYear || !calDaysGrid) return;
                const y = viewDate.getFullYear();
                const m = viewDate.getMonth();
                calMonthYear.textContent = `${indoMonths[m]} ${y}`;

                const firstDayIdx = new Date(y, m, 1).getDay();
                const lastDate = new Date(y, m + 1, 0).getDate();
                const prevLastDate = new Date(y, m, 0).getDate();

                calDaysGrid.innerHTML = '';

                // Hari sisa bulan sebelumnya
                for (let i = firstDayIdx; i > 0; i--) {
                    const prevDay = prevLastDate - i + 1;
                    const cell = document.createElement('div');
                    cell.className = 'text-slate-300 text-xs py-1.5 select-none';
                    cell.textContent = prevDay;
                    calDaysGrid.appendChild(cell);
                }

                // Hari bulan berjalan
                for (let day = 1; day <= lastDate; day++) {
                    const currDate = new Date(y, m, day);
                    currDate.setHours(0, 0, 0, 0);
                    const isPast = currDate < todayObj;
                    const isSelected = (currDate.getTime() === selectedDate.getTime());
                    const isToday = (currDate.getTime() === todayObj.getTime());

                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.textContent = day;

                    if (isPast) {
                        btn.className = 'w-full py-1 text-xs text-slate-300 cursor-not-allowed select-none';
                        btn.disabled = true;
                    } else if (isSelected) {
                        btn.className = 'w-full py-1 text-xs font-black bg-emerald-600 text-white rounded-lg shadow-sm transition';
                    } else if (isToday) {
                        btn.className = 'w-full py-1 text-xs font-bold text-emerald-700 border border-emerald-400 rounded-lg hover:bg-emerald-50 transition';
                    } else {
                        btn.className = 'w-full py-1 text-xs font-semibold text-slate-700 hover:bg-slate-100 rounded-lg transition';
                    }

                    if (!isPast) {
                        btn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            selectedDate = currDate;
                            const ymd = formatDateString(selectedDate);
                            if (hiddenTgl) hiddenTgl.value = ymd;
                            if (displayTglBtn) displayTglBtn.textContent = formatDisplayDate(selectedDate);
                            if (calSelectedPreview) calSelectedPreview.textContent = `${selectedDate.getDate()} ${indoMonths[selectedDate.getMonth()]} ${selectedDate.getFullYear()}`;
                            if (typeof syncTeknisiBusyHours === 'function') {
                                syncTeknisiBusyHours(ymd);
                            }
                            renderCalendar();
                            tglPopover.classList.add('hidden');
                        });
                    }

                    calDaysGrid.appendChild(btn);
                }
            }

            tglTrigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isHidden = tglPopover.classList.contains('hidden');
                if (isHidden) {
                    tglPopover.classList.remove('hidden');
                    if (jamPopover) jamPopover.classList.add('hidden');
                    renderCalendar();
                } else {
                    tglPopover.classList.add('hidden');
                }
            });

            if (btnPrevMonth) {
                btnPrevMonth.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    viewDate.setMonth(viewDate.getMonth() - 1);
                    renderCalendar();
                });
            }

            if (btnNextMonth) {
                btnNextMonth.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    viewDate.setMonth(viewDate.getMonth() + 1);
                    renderCalendar();
                });
            }

            if (btnConfirmTgl) {
                btnConfirmTgl.addEventListener('click', function (e) {
                    e.preventDefault();
                    tglPopover.classList.add('hidden');
                });
            }

            renderCalendar();
        }

        if (jamTrigger && jamPopover) {
            let initialJamVal = hiddenJam ? hiddenJam.value : '09:00';
            let jamParts = initialJamVal.split(':');
            let currentH = jamParts[0] || '09';
            let currentM = jamParts[1] || '00';

            function updateTeknisiTime() {
                const timeStr = currentH + ':' + currentM;
                if (hiddenJam) hiddenJam.value = timeStr;
                if (displayJamBtn) displayJamBtn.textContent = timeStr + ' WITA';
                if (jamPreviewText) jamPreviewText.textContent = timeStr + ' WITA';
            }

            function scrollTeknisiActive() {
                const actH = jamPopover.querySelector('.teknisi-hour-opt.bg-emerald-600');
                const actM = jamPopover.querySelector('.teknisi-minute-opt.bg-emerald-600');
                if (actH) actH.scrollIntoView({ block: 'center', behavior: 'smooth' });
                if (actM) actM.scrollIntoView({ block: 'center', behavior: 'smooth' });
            }

            const jadwalSibukMap = @json($jadwalSibukTeknisi ?? []);

            window.syncTeknisiBusyHours = function (dateStr) {
                if (!jamPopover) return;
                const dayData = jadwalSibukMap[dateStr] || { jam: [], detail: {} };
                const busyHours = dayData.jam || [];
                const busyDetails = dayData.detail || {};

                const hourBtns = jamPopover.querySelectorAll('.teknisi-hour-opt');
                let bookedCount = 0;
                const bookedList = [];

                hourBtns.forEach(function (btn) {
                    const hourVal = btn.getAttribute('data-hour');
                    const badge = btn.querySelector('.teknisi-hour-badge');
                    const isBusy = busyHours.includes(hourVal);

                    if (isBusy) {
                        bookedCount++;
                        btn.disabled = true;
                        const det = busyDetails[hourVal];
                        const detailText = det ? (det.jam + ' (' + det.kode + ')') : (hourVal + ':00');
                        bookedList.push(detailText);

                        btn.setAttribute('title', 'Jam ' + (det ? det.jam : hourVal + ':00') + ' sudah terisi penugasan pesanan lain (' + (det ? det.kode : '') + ').');
                        btn.classList.add('bg-slate-100', 'text-slate-400', 'cursor-not-allowed', 'opacity-50', 'line-through');
                        btn.classList.remove('bg-emerald-600', 'text-white', 'text-slate-700', 'hover:bg-slate-200/80');

                        if (badge) {
                            badge.textContent = 'Penuh';
                            badge.className = 'teknisi-hour-badge text-[9px] font-black text-rose-700 bg-rose-100 border border-rose-300 rounded px-1 py-0.5';
                            badge.classList.remove('hidden');
                        }
                    } else {
                        btn.disabled = false;
                        btn.removeAttribute('title');
                        btn.classList.remove('bg-slate-100', 'text-slate-400', 'cursor-not-allowed', 'opacity-50', 'line-through');

                        if (hourVal === currentH) {
                            btn.classList.add('bg-emerald-600', 'text-white', 'shadow-sm');
                            btn.classList.remove('text-slate-700', 'hover:bg-slate-200/80');
                        } else {
                            btn.classList.add('text-slate-700', 'hover:bg-slate-200/80');
                            btn.classList.remove('bg-emerald-600', 'text-white', 'shadow-sm');
                        }

                        if (badge) {
                            badge.textContent = '';
                            badge.classList.add('hidden');
                        }
                    }
                });

                // Update summary badge
                const summaryBadge = document.getElementById('teknisi_slot_summary_badge');
                if (summaryBadge) {
                    if (bookedCount > 0) {
                        summaryBadge.textContent = bookedCount + ' Jam Penuh';
                        summaryBadge.className = 'text-[9px] font-extrabold text-amber-800 bg-amber-100 border border-amber-300 px-1.5 py-0.5 rounded';
                    } else {
                        summaryBadge.textContent = 'Semua Jam Tersedia';
                        summaryBadge.className = 'text-[9px] font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded';
                    }
                }

                // Info box detail jam penuh
                const infoBox = document.getElementById('teknisi_booked_info_box');
                const infoContent = document.getElementById('teknisi_booked_info_content');
                if (infoBox && infoContent) {
                    if (bookedCount > 0) {
                        infoContent.textContent = bookedList.join(', ');
                        infoBox.classList.remove('hidden');
                    } else {
                        infoBox.classList.add('hidden');
                    }
                }

                // Jika jam terpilih saat ini ternyata PENUH, otomatis geser ke jam pertama yang kosong
                if (busyHours.includes(currentH)) {
                    let firstAvailableBtn = null;
                    hourBtns.forEach(function (btn) {
                        if (!btn.disabled && !firstAvailableBtn) {
                            firstAvailableBtn = btn;
                        }
                    });

                    if (firstAvailableBtn) {
                        currentH = firstAvailableBtn.getAttribute('data-hour');
                        hourBtns.forEach(function (b) {
                            if (!b.disabled) {
                                b.classList.remove('bg-emerald-600', 'text-white', 'shadow-sm');
                                b.classList.add('text-slate-700', 'hover:bg-slate-200/80');
                            }
                        });
                        firstAvailableBtn.classList.add('bg-emerald-600', 'text-white', 'shadow-sm');
                        firstAvailableBtn.classList.remove('text-slate-700', 'hover:bg-slate-200/80');
                        updateTeknisiTime();
                    }
                }
            };

            // Inisialisasi awal sinkronisasi jam sibuk
            const currentSelectedDate = (hiddenTgl && hiddenTgl.value) ? hiddenTgl.value : '';
            if (currentSelectedDate) {
                window.syncTeknisiBusyHours(currentSelectedDate);
            }

            jamTrigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const isHidden = jamPopover.classList.contains('hidden');
                if (isHidden) {
                    const activeDate = hiddenTgl ? hiddenTgl.value : '';
                    if (activeDate && window.syncTeknisiBusyHours) {
                        window.syncTeknisiBusyHours(activeDate);
                    }
                    jamPopover.classList.remove('hidden');
                    if (tglPopover) tglPopover.classList.add('hidden');
                    setTimeout(scrollTeknisiActive, 50);
                } else {
                    jamPopover.classList.add('hidden');
                }
            });

            jamPopover.querySelectorAll('.teknisi-hour-opt').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (this.disabled) return;
                    jamPopover.querySelectorAll('.teknisi-hour-opt').forEach(b => {
                        if (!b.disabled) {
                            b.classList.remove('bg-emerald-600', 'text-white', 'shadow-sm');
                            b.classList.add('text-slate-700', 'hover:bg-slate-200/80');
                        }
                    });
                    this.classList.add('bg-emerald-600', 'text-white', 'shadow-sm');
                    this.classList.remove('text-slate-700', 'hover:bg-slate-200/80');
                    currentH = this.getAttribute('data-hour');
                    updateTeknisiTime();
                });
            });

            jamPopover.querySelectorAll('.teknisi-minute-opt').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    jamPopover.querySelectorAll('.teknisi-minute-opt').forEach(b => {
                        b.classList.remove('bg-emerald-600', 'text-white', 'shadow-sm');
                        b.classList.add('text-slate-700', 'hover:bg-slate-200/80');
                    });
                    this.classList.add('bg-emerald-600', 'text-white', 'shadow-sm');
                    this.classList.remove('text-slate-700', 'hover:bg-slate-200/80');
                    currentM = this.getAttribute('data-minute');
                    updateTeknisiTime();
                });
            });

            if (btnConfirmJam) {
                btnConfirmJam.addEventListener('click', function (e) {
                    e.preventDefault();
                    jamPopover.classList.add('hidden');
                });
            }
        }

        // Tutup popover jika klik di luar kontainer
        document.addEventListener('click', function (e) {
            if (tglContainer && !tglContainer.contains(e.target) && tglPopover) {
                tglPopover.classList.add('hidden');
            }
            if (jamContainer && !jamContainer.contains(e.target) && jamPopover) {
                jamPopover.classList.add('hidden');
            }
        });

        // Kalkulator Real-time Sisa Tagihan untuk Negosiasi Teknisi
        const hargaInput = document.getElementById('harga_diajukan_input');
        const sisaPreview = document.getElementById('preview_sisa_tagihan');
        const nominalDp = {{ ($pemesanan->wajib_dp && $pemesanan->status_dp === 'Lunas') ? (float) $pemesanan->nominal_dp : 0 }};

        if (hargaInput && sisaPreview && nominalDp > 0) {
            hargaInput.addEventListener('input', function () {
                const val = parseFloat(this.value) || 0;
                const sisa = Math.max(0, val - nominalDp);
                sisaPreview.textContent = 'Rp ' + sisa.toLocaleString('id-ID');
            });
        }
    });
</script>
@endpush
@endsection
