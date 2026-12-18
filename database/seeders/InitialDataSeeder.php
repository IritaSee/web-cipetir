<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\Finance;
use App\Models\Gallery;
use App\Models\Info;
use App\Models\Institution;
use App\Models\Page;
use App\Models\Potential;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('is_superadmin', true)->value('id')
            ?? User::query()->value('id');

        Info::query()->firstOrCreate(
            ['mail' => 'pemdes@cipetir-sukabumi.desa.id'],
            [
                'address' => 'Jl. Raya Cipetir, Kec. Kadudampit, Kab. Sukabumi 43153',
                'phone' => '(0266) 123-456',
                'whatsapp' => '6281234567890',
                'socials' => [
                    'instagram' => 'https://instagram.com/pemdescipetir',
                    'facebook' => 'https://facebook.com/pemdescipetir',
                ],
                'work_hours' => [
                    'weekday' => 'Senin - Jumat: 08.00 - 16.00 WIB',
                ],
            ],
        );

        $categories = [
            ['name' => 'Berita Desa', 'slug' => 'berita-desa', 'is_mandatory' => true],
            ['name' => 'Agenda Kegiatan', 'slug' => 'agenda-kegiatan', 'is_mandatory' => true],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'is_mandatory' => true],
            ['name' => 'Laporan Kegiatan', 'slug' => 'laporan-kegiatan', 'is_mandatory' => false],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $model = Category::query()->updateOrCreate(['slug' => $cat['slug']], $cat);
            $categoryMap[$cat['name']] = $model->id;
        }

        $pages = [
            [
                'title' => 'Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) TA 2027',
                'category' => $categoryMap['Berita Desa'],
                'body' => 'Pemerintah Desa Cipetir bersama BPD, tokoh masyarakat, dan perwakilan ketua RT/RW menggelar Musrenbangdes untuk menyepakati skala prioritas pembangunan infrastruktur jalan lingkungan, irigasi pertanian, dan pemberdayaan UMKM lokal.',
                'header_image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=900&q=80',
                'event_date' => '2026-11-18',
                'location' => 'Aula Kantor Desa Cipetir',
                'is_published' => true,
            ],
            [
                'title' => 'Gerakan Jumat Bersih & Normalisasi Saluran Air Kedusunan Cipetir Wetan',
                'category' => $categoryMap['Agenda Kegiatan'],
                'body' => 'Mengantisipasi puncak musim penghujan di wilayah lereng Kadudampit, perangkat desa bersama karang taruna dan warga melaksanakan kerja bakti pembersihan drainase serta penanaman pohon penahan erosi.',
                'header_image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
                'event_date' => '2026-11-27',
                'location' => 'RW 03 & RW 04 Cipetir Wetan',
                'is_published' => true,
            ],
            [
                'title' => 'Jadwal Pelayanan Posyandu Balita & Pemeriksaan Kesehatan Lansia',
                'category' => $categoryMap['Pengumuman'],
                'body' => 'Diberitahukan kepada seluruh warga Desa Cipetir agar membawa buku KIA pada pelaksanaan Posyandu rutin bulanan yang disertai pemberian makanan tambahan (PMT) bergizi dan cek tekanan darah gratis.',
                'header_image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
                'event_date' => '2026-12-02',
                'location' => 'Posyandu Melati 1 - 6 Desa Cipetir',
                'is_published' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->firstOrCreate(
                ['title' => $page['title']],
                array_merge($page, ['author' => $authorId]),
            );
        }

        if (Structure::query()->count() === 0) {
            $kades = Structure::query()->create([
                'name' => 'H. Endang Suryana, S.IP.',
                'title' => 'Kepala Desa Cipetir',
                'group' => 'Pimpinan',
                'period' => 'Periode 2024 - 2032',
                'tugas' => 'Memimpin penyelenggaraan Pemerintahan Desa, pelaksanaan pembangunan, pembinaan kemasyarakatan, dan pemberdayaan masyarakat.',
            ]);

            $sekdes = Structure::query()->create([
                'name' => 'Deden Kurniawan, S.Pd.',
                'title' => 'Sekretaris Desa (Sekdes)',
                'group' => 'Sekretariat',
                'period' => 'Periode 2024 - 2032',
                'tugas' => 'Membantu Kepala Desa dalam bidang administrasi pemerintahan desa dan koordinasi perangkat.',
                'above' => $kades->id,
                'par' => $kades->id,
            ]);

            $staffList = [
                ['name' => 'Siti Aminah, A.Md.', 'title' => 'Kaur Keuangan', 'group' => 'Kepala Urusan'],
                ['name' => 'Rizki Ramadhan', 'title' => 'Kaur Tata Usaha & Umum', 'group' => 'Kepala Urusan'],
                ['name' => 'Asep Hidayatullah', 'title' => 'Kaur Perencanaan', 'group' => 'Kepala Urusan'],
                ['name' => 'Ujang Supriatna', 'title' => 'Kasi Pemerintahan', 'group' => 'Kepala Seksi'],
                ['name' => 'Cecep Firmansyah', 'title' => 'Kasi Kesejahteraan & Pembangunan', 'group' => 'Kepala Seksi'],
                ['name' => 'Neng Lilis Suryani', 'title' => 'Kasi Pelayanan', 'group' => 'Kepala Seksi'],
                ['name' => 'Usep Saepudin', 'title' => 'Kepala Dusun I (Cipetir Kulon)', 'group' => 'Kewilayahan'],
                ['name' => 'Maman Abdurrahman', 'title' => 'Kepala Dusun II (Cipetir Wetan)', 'group' => 'Kewilayahan'],
            ];

            foreach ($staffList as $staff) {
                Structure::query()->create([
                    'name' => $staff['name'],
                    'title' => $staff['title'],
                    'group' => $staff['group'],
                    'above' => $sekdes->id,
                    'par' => $sekdes->id,
                ]);
            }
        }

        if (Institution::query()->count() === 0) {
            $bpd = Institution::query()->create([
                'institution_type' => 'BPD',
                'institution_name' => 'Badan Permusyawaratan Desa (BPD)',
                'description' => 'Lembaga perwujudan demokrasi dalam penyelenggaraan pemerintahan desa dan penyalur aspirasi masyarakat.',
            ]);
            $bpd->members()->createMany([
                ['name' => 'Drs. H. Ahmad Fauzi', 'title' => 'Ketua BPD'],
                ['name' => 'Yayan Mulyana', 'title' => 'Wakil Ketua BPD'],
                ['name' => 'Rina Marlina, S.E.', 'title' => 'Sekretaris BPD'],
            ]);

            $lpm = Institution::query()->create([
                'institution_type' => 'LPM',
                'institution_name' => 'Lembaga Pemberdayaan Masyarakat (LPM)',
                'description' => 'Mitra pemerintah desa dalam menyusun rencana pembangunan partisipatif dan menggerakkan swadaya gotong royong.',
            ]);
            $lpm->members()->createMany([
                ['name' => 'H. Tatang Sutisna', 'title' => 'Ketua LPM'],
                ['name' => 'Dedi Supriadi', 'title' => 'Sekretaris LPM'],
                ['name' => 'Ai Nurhayati', 'title' => 'Bendahara LPM'],
            ]);
        }

        if (Finance::query()->count() === 0) {
            $f2026 = Finance::query()->create([
                'year' => 2026,
                'type' => 'APBDes Perubahan TA 2026',
                'start_bal' => 125000000,
                'income' => 1850000000,
                'expense' => 1420000000,
            ]);
            $f2026->justifications()->createMany([
                [
                    'title' => 'Pembangunan & Rabat Beton Jalan Lingkungan Kp. Babakan RW 02',
                    'amount' => 420000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengecoran jalan desa sepanjang 450 meter dengan lebar 3 meter untuk memperlancar akses distribusi hasil pertanian warga.',
                ],
                [
                    'title' => 'Rehabilitasi Saluran Irigasi & Drainase Pertanian Cipetir Wetan',
                    'amount' => 315000000,
                    'progress_pct' => 85,
                    'photo_url' => 'https://images.unsplash.com/photo-1589939705384-5185137a7f0f?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Perbaikan dinding penahan tanah dan saluran air irigasi seluas 35 hektare lahan sawah produktif.',
                ],
                [
                    'title' => 'Penyaluran Bantuan Langsung Tunai (BLT) Dana Desa & Ketahanan Pangan',
                    'amount' => 360000000,
                    'progress_pct' => 75,
                    'photo_url' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Penyaluran bantuan kepada 100 Keluarga Penerima Manfaat (KPM) serta pengadaan bibit hortikultura.',
                ],
                [
                    'title' => 'Peningkatan Sarana Posyandu & Pencegahan Stunting Balita',
                    'amount' => 145000000,
                    'progress_pct' => 60,
                    'photo_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengadaan alat ukur antropometri digital, pemberian makanan tambahan (PMT), dan insentif kader kesehatan di 6 Posyandu.',
                ],
                [
                    'title' => 'Digitalisasi Pelayanan Desa & Pengembangan Portal Informasi Publik',
                    'amount' => 180000000,
                    'progress_pct' => 90,
                    'photo_url' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengadaan perangkat pelayanan terpadu, jaringan internet kantor desa, dan sistem informasi pelayanan publik.',
                ],
            ]);

            $f2025 = Finance::query()->create([
                'year' => 2025,
                'type' => 'Realisasi Akhir APBDes TA 2025',
                'start_bal' => 98000000,
                'income' => 1720000000,
                'expense' => 1693000000,
            ]);
            $f2025->justifications()->createMany([
                [
                    'title' => 'Pembangunan Tembok Penahan Tanah (TPT) Area Rawan Longsor RW 04',
                    'amount' => 510000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pembangunan TPT sepanjang 120 meter di titik rawan pergeseran tanah wilayah RW 04.',
                ],
                [
                    'title' => 'Penyertaan Modal BUMDes Cipetir Mandiri Unit Agrowisata',
                    'amount' => 450000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pengembangan kios produk UMKM lokal dan penataan area wisata edukasi pertanian.',
                ],
                [
                    'title' => 'Pemasangan 45 Titik Penerangan Jalan Umum (PJU) Tenaga Surya',
                    'amount' => 733000000,
                    'progress_pct' => 100,
                    'photo_url' => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=900&q=80',
                    'info' => 'Pemasangan lampu jalan hemat energi di seluruh jalur utama penghubung antar-kedusunan.',
                ],
            ]);
        }

        $statsRows = [
            [
                'year' => 2026,
                'total_population' => 6420,
                'total_kk' => 1985,
                'male_population' => 3250,
                'female_population' => 3170,
                'total_dusun' => 4,
                'total_rt' => 16,
                'age_0_5' => 540,
                'age_6_12' => 780,
                'age_13_17' => 690,
                'age_18_58' => 3760,
                'age_59_plus' => 650,
            ],
            [
                'year' => 2025,
                'total_population' => 6295,
                'total_kk' => 1940,
                'male_population' => 3185,
                'female_population' => 3110,
                'total_dusun' => 4,
                'total_rt' => 16,
                'age_0_5' => 525,
                'age_6_12' => 770,
                'age_13_17' => 680,
                'age_18_58' => 3685,
                'age_59_plus' => 635,
            ],
        ];

        foreach ($statsRows as $stat) {
            Stat::query()->updateOrCreate(['year' => $stat['year']], $stat);
        }

        $services = [
            [
                'name' => 'Surat Pengantar KTP & Kartu Keluarga (KK)',
                'slug' => 'surat-pengantar-ktp-kk',
                'description' => 'Layanan penerbitan surat pengantar tingkat desa untuk perekaman e-KTP baru, pembaruan data, atau penerbitan Kartu Keluarga baru.',
                'requirements' => [
                    'Fotokopi Kartu Keluarga (KK) lama / Akta Kelahiran',
                    'Surat Pengantar dari Ketua RT dan RW setempat',
                    'Surat Keterangan Kehilangan dari Kepolisian (jika hilang)',
                ],
                'procedure' => [
                    'Pemohon meminta surat pengantar dari RT/RW setempat.',
                    'Datang ke loket pelayanan Kantor Desa Cipetir dengan membawa berkas.',
                    'Petugas memverifikasi kelengkapan berkas dan mencetak surat pengantar.',
                    'Penandatanganan oleh Kepala Desa / Sekretaris Desa.',
                ],
                'processing_time' => '1 Hari Kerja',
                'fee' => 'Gratis (Rp 0)',
                'form_file_url' => null,
            ],
            [
                'name' => 'Surat Keterangan Usaha (SKU)',
                'slug' => 'surat-keterangan-usaha',
                'description' => 'Surat resmi yang menerangkan domisili dan jenis usaha mikro/kecil milik warga Desa Cipetir untuk pengajuan KUR atau NIB.',
                'requirements' => [
                    'Fotokopi KTP dan Kartu Keluarga pemohon',
                    'Surat Pengantar RT/RW yang menerangkan keberadaan usaha',
                    'Foto tempat/lokasi usaha yang sedang berjalan',
                ],
                'procedure' => [
                    'Menyerahkan berkas persyaratan ke meja pelayanan desa.',
                    'Verifikasi lapangan singkat oleh perangkat desa jika diperlukan.',
                    'Penerbitan dan pengesahan Surat Keterangan Usaha.',
                ],
                'processing_time' => '1 Hari Kerja',
                'fee' => 'Gratis (Rp 0)',
                'form_file_url' => null,
            ],
            [
                'name' => 'Surat Keterangan Tidak Mampu (SKTM)',
                'slug' => 'surat-keterangan-tidak-mampu',
                'description' => 'Surat rekomendasi resmi desa untuk keperluan keringanan biaya pendidikan (beasiswa/KIP), kesehatan, maupun bantuan sosial.',
                'requirements' => [
                    'Fotokopi KTP dan Kartu Keluarga pemohon',
                    'Surat Pengantar dari RT dan RW setempat',
                    'Surat pernyataan kondisi ekonomi keluarga',
                ],
                'procedure' => [
                    'Mengajukan surat pengantar melalui RT/RW.',
                    'Pengecekan data DTKS oleh operator desa.',
                    'Penerbitan SKTM untuk diteruskan ke tingkat Kecamatan jika diperlukan.',
                ],
                'processing_time' => '30 Menit',
                'fee' => 'Gratis (Rp 0)',
                'form_file_url' => null,
            ],
            [
                'name' => 'Surat Keterangan Domisili Warga / Lembaga',
                'slug' => 'surat-keterangan-domisili',
                'description' => 'Keterangan tempat tinggal sementara bagi warga pendatang maupun keterangan domisili sekretariat organisasi/yayasan di Desa Cipetir.',
                'requirements' => [
                    'Fotokopi KTP pemohon / pengurus lembaga',
                    'Surat Pengantar RT/RW lokasi domisili',
                    'Akta pendirian (khusus untuk lembaga/yayasan)',
                ],
                'procedure' => [
                    'Melapor ke Ketua RT/RW setempat maksimal 2x24 jam.',
                    'Membawa surat pengantar ke Kantor Desa Cipetir.',
                    'Pencatatan buku register penduduk dan penerbitan surat.',
                ],
                'processing_time' => '1 Hari Kerja',
                'fee' => 'Gratis (Rp 0)',
                'form_file_url' => null,
            ],
            [
                'name' => 'Surat Pengantar Nikah (N1 - N4)',
                'slug' => 'surat-pengantar-nikah',
                'description' => 'Pengurusan berkas administrasi pernikahan tingkat desa untuk pendaftaran ke Kantor Urusan Agama (KUA) Kecamatan Kadudampit.',
                'requirements' => [
                    'Fotokopi KTP, KK, dan Akta Kelahiran calon pengantin',
                    'Surat Pengantar RT/RW dan pas foto latar biru 2x3 (4 lembar)',
                    'Akta Cerai asli (jika berstatus janda/duda)',
                ],
                'procedure' => [
                    'Mengajukan pengantar nikah dari Ketua RT/RW.',
                    'Verifikasi status kependudukan di Kantor Desa.',
                    'Penerbitan formulir N1-N4 untuk didaftarkan ke KUA.',
                ],
                'processing_time' => '1 Hari Kerja',
                'fee' => 'Gratis (Rp 0)',
                'form_file_url' => null,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service);
        }

        $potentials = [
            [
                'sector' => 'UMKM',
                'title' => 'Gula Aren Semut & Aren Cetak Murni (500g)',
                'price_label' => 'Rp 25.000 / Kemasan',
                'description' => 'Produk olahan nira aren murni tanpa bahan pengawet dari penyadap tradisional Desa Cipetir. Tersedia kemasan pouch gula semut dan aren cetak.',
                'owner_or_manager' => 'UMKM Barokah Cipetir',
                'contact_phone' => '6281234567802',
                'location_address' => 'Kampung Babakan, RT 02/RW 01',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'sector' => 'Pertanian',
                'title' => 'Paket Sayuran Segar Dataran Tinggi (Cabai, Tomat & Buncis)',
                'price_label' => 'Rp 15.000 / Paket',
                'description' => 'Komoditas sayuran hortikultura segar yang dipanen langsung pada pagi hari dari lahan pertanian subur kaki Gunung Gede Pangrango.',
                'owner_or_manager' => 'Kelompok Tani Mukti Cipetir',
                'contact_phone' => '6281234567801',
                'location_address' => 'Kedusunan Cipetir Wetan, RW 03',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'sector' => 'Wisata',
                'title' => 'Agrowisata Petik Sayur & Panorama Lereng Kadudampit',
                'price_label' => 'Rp 20.000 / Tiket Masuk',
                'description' => 'Destinasi wisata edukasi pertanian keluarga dengan pemandangan hamparan hijau pegunungan, udara sejuk, dan area berkemah akhir pekan.',
                'owner_or_manager' => 'BUMDes Cipetir Mandiri',
                'contact_phone' => '6281234567803',
                'location_address' => 'Area Perbukitan Cipetir Kulon',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80',
                'is_featured' => true,
            ],
            [
                'sector' => 'UMKM',
                'title' => 'Keripik Singkong Rempah & Aneka Camilan PKK',
                'price_label' => 'Rp 12.000 / Bungkus',
                'description' => 'Camilan renyah berbahan dasar singkong lokal pilihan dengan bumbu rempah racikan kelompok wanita tani dan PKK Desa Cipetir.',
                'owner_or_manager' => 'KWT Melati Cipetir',
                'contact_phone' => '6281234567805',
                'location_address' => 'Kampung Cipetir Tengah, RW 02',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1566478989037-eec170784d0b?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
            ],
            [
                'sector' => 'Peternakan',
                'title' => 'Pembibitan Domba Garut & Pupuk Kompos Organik',
                'price_label' => 'Rp 18.000 / Karung Kompos',
                'description' => 'Budidaya ternak domba pedaging/bibit serta pengolahan limbah organik menjadi pupuk kompos siap pakai untuk lahan pertanian.',
                'owner_or_manager' => 'Koperasi Ternak Harapan Jaya',
                'contact_phone' => '6281234567804',
                'location_address' => 'Kampung Pasirangin, RW 04',
                'thumbnail_url' => 'https://images.unsplash.com/photo-1484557985045-edf25e08da73?auto=format&fit=crop&w=900&q=80',
                'is_featured' => false,
            ],
        ];

        foreach ($potentials as $potential) {
            Potential::query()->firstOrCreate(['title' => $potential['title']], $potential);
        }

        $galleries = [
            [
                'title' => 'Panen Raya Sayuran Kelompok Tani Mukti',
                'caption' => 'Kegiatan panen bersama hasil pertanian hortikultura warga Desa Cipetir di kawasan kaki Gunung Gede.',
                'media_url' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1000&q=80',
                'album_category' => 'Pertanian & UMKM',
            ],
            [
                'title' => 'Pengecoran Jalan Lingkungan RW 02',
                'caption' => 'Gotong royong warga dan tim pelaksana kegiatan desa dalam pembangunan rabat beton jalan penghubung kampung.',
                'media_url' => 'https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=1000&q=80',
                'album_category' => 'Pembangunan',
            ],
            [
                'title' => 'Musyawarah Desa & Sosialisasi Program',
                'caption' => 'Rapat koordinasi perangkat desa bersama BPD dan tokoh masyarakat di Aula Kantor Desa Cipetir.',
                'media_url' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1000&q=80',
                'album_category' => 'Pemerintahan',
            ],
            [
                'title' => 'Pelayanan Posyandu & Pemeriksaan Balita',
                'caption' => 'Kader Posyandu Desa Cipetir melakukan penimbangan berat badan dan pengukuran tinggi balita secara berkala.',
                'media_url' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1000&q=80',
                'album_category' => 'Sosial & Kesehatan',
            ],
            [
                'title' => 'Panorama Pagi Wilayah Kadudampit',
                'caption' => 'Suasana asri perbukitan hijau Desa Cipetir di pagi hari yang menjadi daya tarik wisata alam.',
                'media_url' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1000&q=80',
                'album_category' => 'Wisata Desa',
            ],
        ];

        foreach ($galleries as $gallery) {
            Gallery::query()->firstOrCreate(['title' => $gallery['title']], $gallery);
        }

        Complaint::query()->firstOrCreate(
            ['ticket_code' => 'CPT-2026-001'],
            [
                'sender_name' => 'Warga Kp. Babakan',
                'sender_phone' => '081234567890',
                'category' => 'Infrastruktur & Jalan',
                'subject' => 'Perbaikan Saluran Drainase RT 03 Kp. Babakan',
                'message' => 'Mohon perbaikan saluran drainase yang tersumbat saat hujan deras di RT 03 Kp. Babakan.',
                'status' => 'Diproses',
                'admin_response' => 'Laporan telah diterima Kasi Kesejahteraan & Pembangunan. Tim teknis desa dijadwalkan melakukan peninjauan lokasi bersama Ketua RT 03.',
                'handled_by' => $authorId,
            ],
        );
    }
}
