@extends('layouts.app')

@section('title', 'Lapor Pengaduan Warga - Desa Cipetir Kab. Sukabumi')

@section('content')
<div x-data="{
    form: { sender_name: '', sender_phone: '', category: '', subject: '', message: '' },
    submittedTicket: @js(session('submittedTicket')),
    ticketInput: @js($defaultTicketCode ?: 'CPT-2026-001'),
    tickets: @js($initialTickets),
    result: null,
    submitting: false,
    errorMessage: '',
    init() {
        const tracked = @js(session('trackedTicket'));
        if (tracked) {
            this.tickets[tracked.ticket_code] = tracked;
            this.result = tracked;
        } else if (this.ticketInput && this.tickets[this.ticketInput]) {
            this.result = this.tickets[this.ticketInput];
        }
    },
    async submitComplaint() {
        this.submitting = true;
        this.errorMessage = '';
        try {
            const res = await fetch('{{ route('complaints.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(this.form)
            });
            const data = await res.json();
            if (!res.ok) {
                this.errorMessage = data.message || 'Gagal mengirim laporan. Periksa kembali isian Anda.';
                return;
            }
            const t = data.ticket;
            this.tickets[t.ticket_code] = t;
            this.submittedTicket = t.ticket_code;
            this.ticketInput = t.ticket_code;
            this.result = t;
            this.form = { sender_name: '', sender_phone: '', category: '', subject: '', message: '' };
        } catch (e) {
            this.errorMessage = 'Terjadi kesalahan jaringan saat mengirim laporan.';
        } finally {
            this.submitting = false;
        }
    },
    async checkTicket() {
        const key = this.ticketInput.trim().toUpperCase();
        if (!key) {
            this.result = 'not_found';
            return;
        }
        try {
            const res = await fetch('{{ route('complaints.track') }}?ticket_code=' + encodeURIComponent(key), {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) {
                this.result = 'not_found';
                return;
            }
            const data = await res.json();
            this.result = data.found ? data.ticket : 'not_found';
        } catch (e) {
            this.result = this.tickets[key] ? this.tickets[key] : 'not_found';
        }
    }
}">
    <!-- Header Banner -->
    <section class="bg-gradient-to-br from-cipetir-dark via-cipetir-green to-cipetir-dark text-white py-12 border-b-4 border-cipetir-gold">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-2 text-xs text-emerald-200 mb-3">
                <a href="{{ route('home') }}" class="hover:text-cipetir-gold">Beranda</a>
                <span>/</span>
                <span class="text-cipetir-goldLight font-bold">Lapor Warga</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Layanan Aspirasi & Pengaduan Warga</h1>
            <p class="text-sm sm:text-base text-emerald-100 max-w-2xl mt-2">
                Sampaikan laporan kendala infrastruktur, pelayanan desa, maupun usulan pembangunan. Simpan kode tiket Anda untuk memantau tindak lanjut secara transparan.
            </p>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Form Laporan Baru (7 Kolom) -->
            <div class="lg:col-span-7 bg-white dark:bg-gray-800 rounded-2xl p-6 sm:p-8 border border-gray-200 dark:border-gray-700 shadow-sm">
                <h2 class="text-xl font-extrabold text-cipetir-dark dark:text-white mb-1">Formulir Pengaduan Baru</h2>
                <p class="text-xs text-gray-500 mb-6">Identitas pelapor dijaga kerahasiaannya untuk keperluan verifikasi tindak lanjut.</p>

                <!-- Notifikasi Simulasi Sukses -->
                <div x-show="submittedTicket" x-cloak class="mb-6 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 border border-emerald-300 text-xs">
                    <p class="font-extrabold text-cipetir-green dark:text-cipetir-gold">Laporan Berhasil Dikirim!</p>
                    <p class="text-gray-700 dark:text-gray-300 mt-1">Simpan Kode Tiket Anda: <strong class="px-2 py-0.5 rounded bg-cipetir-gold text-cipetir-dark font-mono" x-text="submittedTicket"></strong></p>
                </div>

                <form @submit.prevent="submitComplaint()" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1.5">Nama Lengkap Pelapor *</label>
                            <input type="text" x-model="form.sender_name" required placeholder="Contoh: Asep Saepuloh" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-xs sm:text-sm outline-none focus:border-cipetir-green">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1.5">No. WhatsApp / Telepon *</label>
                            <input type="tel" x-model="form.sender_phone" required placeholder="0812xxxxxxxx" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-xs sm:text-sm outline-none focus:border-cipetir-green">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1.5">Kategori Laporan *</label>
                            <select x-model="form.category" required class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-xs sm:text-sm outline-none focus:border-cipetir-green">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Infrastruktur & Jalan">Infrastruktur & Jalan Desa</option>
                                <option value="Pelayanan Administrasi">Pelayanan Administrasi</option>
                                <option value="Bantuan Sosial">Bantuan Sosial & Kependudukan</option>
                                <option value="Keamanan & Lingkungan">Keamanan & Kebersihan Lingkungan</option>
                                <option value="Aspirasi Pembangunan">Aspirasi / Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase mb-1.5">Judul / Subjek Singkat *</label>
                            <input type="text" x-model="form.subject" required placeholder="Contoh: Lampu PJU Mati di Kp. Babakan" class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-xs sm:text-sm outline-none focus:border-cipetir-green">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase mb-1.5">Rincian Laporan & Patokan Lokasi *</label>
                        <textarea x-model="form.message" rows="4" required placeholder="Jelaskan kronologi, patokan lokasi RT/RW, atau detail keluhan..." class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-xs sm:text-sm outline-none focus:border-cipetir-green"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase mb-1.5">Foto Bukti / Lampiran (Opsional)</label>
                        <input type="file" accept="image/*,.pdf" class="w-full text-xs text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-cipetir-green hover:file:bg-emerald-100 cursor-pointer border border-gray-200 dark:border-gray-700 rounded-xl">
                    </div>

                    <button type="submit" class="w-full bg-cipetir-green hover:bg-cipetir-emerald text-white font-extrabold text-sm py-3.5 px-6 rounded-xl shadow-md transition">
                        Kirim Laporan & Dapatkan Kode Tiket
                    </button>
                </form>
            </div>

            <!-- Panel Lacak Status Tiket (5 Kolom) -->
            <div id="lacak-tiket" class="lg:col-span-5 bg-cipetir-green text-white rounded-2xl p-6 sm:p-8 shadow-lg border-t-4 border-cipetir-gold">
                <h2 class="text-xl font-extrabold mb-1">Lacak Status Pengaduan</h2>
                <p class="text-xs text-emerald-100 mb-5">Masukkan kode tiket Anda (contoh: <code class="bg-black/30 px-1.5 py-0.5 rounded text-cipetir-gold">CPT-2026-001</code>).</p>

                <div class="flex gap-2 mb-6">
                    <input 
                        type="text" 
                        x-model="ticketInput" 
                        placeholder="CPT-2026-001" 
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white text-cipetir-dark font-extrabold text-sm uppercase outline-none focus:ring-2 focus:ring-cipetir-gold"
                    >
                    <button @click="checkTicket()" type="button" class="bg-cipetir-gold hover:bg-cipetir-goldLight text-cipetir-dark font-extrabold text-sm px-5 py-2.5 rounded-xl transition">
                        Cek
                    </button>
                </div>

                <template x-if="result && result !== 'not_found'">
                    <div class="bg-cipetir-dark/95 rounded-xl p-5 border border-emerald-700/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono font-extrabold text-cipetir-gold" x-text="result.ticket_code"></span>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-amber-400/20 text-cipetir-goldLight border border-cipetir-gold/40" x-text="result.status"></span>
                        </div>
                        <div>
                            <p class="text-[11px] text-gray-400" x-text="result.category"></p>
                            <h3 class="text-sm font-extrabold text-white mt-0.5" x-text="result.subject"></h3>
                        </div>
                        <div class="pt-3 border-t border-gray-800">
                            <p class="text-[11px] font-extrabold uppercase text-emerald-400 mb-1">Tanggapan Admin Desa:</p>
                            <p class="text-xs text-gray-300 leading-relaxed" x-text="result.admin_response"></p>
                            <p class="text-[10px] text-gray-500 mt-2">Diperbarui: <span x-text="result.updated_at"></span></p>
                        </div>
                    </div>
                </template>

                <template x-if="result === 'not_found'">
                    <div class="bg-red-950/70 border border-red-500/40 rounded-xl p-4 text-xs text-red-200">
                        Kode tiket tidak ditemukan. Periksa kembali penulisan kode tiket Anda.
                    </div>
                </template>
            </div>

        </div>
    </section>
</div>
@endsection