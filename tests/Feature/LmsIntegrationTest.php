<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Notifikasi;
use App\Models\PaketUjian;
use App\Models\Pembayaran;
use App\Models\PengampuKelas;
use App\Models\SesiSpp;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\TahunAjaran;
use App\Models\Ujian;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LmsIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_redirects_per_role_and_role_middleware_enforces_access(): void
    {
        $admin = User::where('role', 'admin')->first();
        $guru  = User::where('role', 'guru')->first();
        $siswa = User::where('role', 'siswa')->first();

        // 1. Siswa login via NISN
        $this->post('/login', ['username' => $siswa->username, 'password' => 'password'])
            ->assertRedirect(route('siswa.dashboard'));
        $this->get('/siswa')->assertOk()->assertSee('Portal Siswa');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/guru')->assertRedirect('/login');

        // 2. Saat siswa masih login di tab lain, membuka /login tetap menampilkan halaman login (tidak langsung masuk /siswa)
        $this->get('/login')->assertOk();

        // 3. Login Admin di tab lain tidak menimpa sesi Siswa dan tidak 403
        $this->post('/login', ['username' => 'admin', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Admin');
        $this->get('/siswa')->assertOk()->assertSee('Portal Siswa');

        // 4. Logout dari halaman Admin hanya mengeluarkan Admin, Siswa tetap login
        $this->from('/admin/dashboard')->post('/logout')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/siswa')->assertOk();

        // 5. RoleMiddleware menolak (403) jika role user tidak sesuai dengan guard route
        $this->actingAs($siswa, 'admin')->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($admin, 'guru')->get('/guru')->assertForbidden();
        $this->actingAs($guru, 'siswa')->get('/siswa')->assertForbidden();

        // 6. Login Guru via email
        $this->post('/login', ['username' => $guru->email, 'password' => 'password'])
            ->assertRedirect(route('guru.dashboard'));
        $this->get('/guru')->assertOk()->assertSee('Portal Guru');
    }

    public function test_all_admin_pages_and_crud_operations_work(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin, 'admin');

        // Render all admin index & create pages
        foreach ([
            'admin.dashboard',
            'admin.siswa.index',
            'admin.siswa.create',
            'admin.guru.index',
            'admin.guru.create',
            'admin.impor.index',
            'admin.nilai.index',
            'admin.nilai.create',
            'admin.tahun-ajaran.index',
            'admin.tahun-ajaran.create',
            'admin.rombel.index',
            'admin.rombel.create',
            'admin.wali-kelas.index',
            'admin.mapel.index',
            'admin.mapel.create',
            'admin.plotting-guru.index',
            'admin.plotting-guru.create',
            'admin.jadwal.index',
            'admin.jadwal.create',
            'admin.ujian.index',
            'admin.ujian.create',
            'admin.ujian.token',
            'admin.pengumuman.index',
            'admin.pengumuman.create',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }

        // Tahun Ajaran CRUD
        $this->post(route('admin.tahun-ajaran.store'), [
            'nama'            => '2027/2028',
            'semester'        => 'Ganjil',
            'tanggal_mulai'   => '2027-07-12',
            'tanggal_selesai' => '2027-12-20',
            'aktif'           => '1',
        ])->assertRedirect(route('admin.tahun-ajaran.index'));

        $tahun = TahunAjaran::where('nama', '2027/2028')->firstOrFail();
        $this->assertTrue($tahun->aktif);

        // Create Guru + Siswa + Rombel + Mapel + Plotting + Jadwal + Pengumuman + Nilai + Paket Ujian
        $this->post(route('admin.guru.store'), [
            'name'          => 'Siti Aminah, M.Pd',
            'email'         => 'siti@arrahma.test',
            'password'      => 'password123',
            'nip'           => '199201012020012005',
            'jenis_kelamin' => 'P',
        ])->assertRedirect(route('admin.guru.index'));
        $guruBaru = Guru::where('nip', '199201012020012005')->firstOrFail();

        $this->post(route('admin.rombel.store'), [
            'tahun_ajaran_id' => $tahun->id,
            'nama'            => 'X IPA 1',
            'tingkat'         => 'X',
            'jurusan'         => 'IPA',
            'wali_kelas_id'   => $guruBaru->user_id,
        ])->assertRedirect(route('admin.rombel.index'));
        $rombelBaru = Kelas::where('nama', 'X IPA 1')->firstOrFail();

        $this->post(route('admin.siswa.store'), [
            'name'          => 'Zaki Mubarak',
            'email'         => 'zaki@arrahma.test',
            'password'      => 'password123',
            'nis'           => '2027001',
            'nisn'          => '0099887766',
            'jenis_kelamin' => 'L',
            'rombel_id'     => $rombelBaru->id,
        ])->assertRedirect(route('admin.siswa.index'));
        $siswaBaru = Siswa::where('nis', '2027001')->firstOrFail();

        $this->post(route('admin.mapel.store'), [
            'kode'     => 'KIM',
            'nama'     => 'Kimia',
            'kelompok' => 'Peminatan',
            'fase'     => 'E',
        ])->assertRedirect(route('admin.mapel.index'));
        $mapelBaru = MataPelajaran::where('kode', 'KIM')->firstOrFail();

        $this->post(route('admin.plotting-guru.store'), [
            'rombel_id' => $rombelBaru->id,
            'mapel_id'  => $mapelBaru->id,
            'guru_id'   => $guruBaru->id,
        ])->assertRedirect(route('admin.plotting-guru.index'));
        $plotting = PengampuKelas::where('kelas_id', $rombelBaru->id)->firstOrFail();

        $this->post(route('admin.jadwal.store'), [
            'plotting_id' => $plotting->id,
            'hari'        => '3',
            'jam_mulai'   => '07:00',
            'jam_selesai' => '08:30',
            'ruang'       => 'Lab Kimia',
        ])->assertRedirect(route('admin.jadwal.index'));

        // Cek deteksi bentrok jadwal
        $this->post(route('admin.jadwal.store'), [
            'plotting_id' => $plotting->id,
            'hari'        => '3',
            'jam_mulai'   => '07:30',
            'jam_selesai' => '09:00',
            'ruang'       => 'R.105',
        ])->assertSessionHasErrors('jam_mulai');

        $this->post(route('admin.nilai.store'), [
            'siswa_id'        => $siswaBaru->id,
            'mapel_id'        => $mapelBaru->id,
            'tahun_ajaran_id' => $tahun->id,
            'tugas'           => 80,
            'uts'             => 90,
            'uas'             => 100,
        ])->assertRedirect(route('admin.nilai.index'));
        $this->assertDatabaseHas('nilai_semesters', [
            'siswa_id' => $siswaBaru->id,
            'mapel_id' => $mapelBaru->id,
            'akhir'    => 91.00,
        ]);

        // Ujian terpusat & token
        $this->post(route('admin.ujian.store'), [
            'nama'            => 'PTS Ganjil 2027',
            'jenis'           => 'UTS',
            'tahun_ajaran_id' => $tahun->id,
            'tanggal_mulai'   => '2027-10-01',
            'tanggal_selesai' => '2027-10-10',
        ])->assertRedirect(route('admin.ujian.index'));
        $paket = PaketUjian::where('nama', 'PTS Ganjil 2027')->firstOrFail();

        $this->post(route('admin.ujian.jadwal.store', $paket), [
            'rombel_id'   => $rombelBaru->id,
            'mapel_id'    => $mapelBaru->id,
            'tanggal'     => '2027-10-02',
            'jam_mulai'   => '07:30',
            'jam_selesai' => '09:00',
            'ruang'       => 'R.101',
        ])->assertRedirect(route('admin.ujian.jadwal.index', $paket));

        $this->post(route('admin.ujian.jadwal.token-semua', $paket))->assertRedirect();
        $this->get(route('admin.ujian.token', ['ujian_id' => $paket->id, 'rombel_id' => $rombelBaru->id]))->assertOk();

        // Pengumuman (poster gambar tanpa wajib teks isi)
        Storage::fake('public');
        $this->post(route('admin.pengumuman.store'), [
            'judul'    => 'Poster PPDB 2027',
            'kategori' => 'Kegiatan',
            'gambar'   => UploadedFile::fake()->image('poster-ppdb.jpg', 800, 1000),
            'status'   => 'Terbit',
        ])->assertRedirect(route('admin.pengumuman.index'));
        $this->assertDatabaseHas('pengumumans', ['judul' => 'Poster PPDB 2027', 'status' => 'Terbit']);
        $this->get('/')->assertOk()->assertSee('Poster PPDB 2027');
    }

    public function test_guru_and_siswa_end_to_end_lms_flows(): void
    {
        Storage::fake('local');

        $guruUser  = User::where('username', '199001012015032001')->firstOrFail();
        $siswaUser = User::where('username', '0012345678')->firstOrFail();
        $pengampu  = PengampuKelas::where('guru_id', $guruUser->guru->id)->firstOrFail();

        // 1. Guru renders all pages & opens presensi session
        $this->actingAs($guruUser, 'guru');
        foreach (['guru.dashboard', 'guru.materi', 'guru.presensi', 'guru.tugas', 'guru.ujian', 'guru.koreksi', 'guru.nilai'] as $r) {
            $this->get(route($r))->assertOk();
        }

        $bukaRes = $this->postJson(route('guru.presensi.buka'), [
            'kelas_id'     => $pengampu->kelas_id,
            'pertemuan_ke' => 2,
            'durasi_menit' => 30,
        ])->assertOk()->json();

        $sesiId = $bukaRes['sesi_id'];
        $dataSesi = $this->getJson(route('guru.presensi.data', $sesiId))->assertOk()->json();
        $kodeSesi = $dataSesi['kode'];

        // Guru upload materi PDF
        $this->post(route('guru.materi.store'), [
            'pengampu_kelas_id' => $pengampu->id,
            'judul'             => 'Modul Limit Fungsi',
            'bab'               => 'Bab 2',
            'jenis'             => 'pdf',
            'status'            => 'terbit',
            'berkas'            => UploadedFile::fake()->create('modul.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('guru.materi'));

        // Guru buat tugas
        $this->post(route('guru.tugas.store'), [
            'pengampu_kelas_id' => $pengampu->id,
            'judul'             => 'Tugas Limit Fungsi',
            'jenis'             => 'individu',
            'tenggat'           => now()->addDays(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        // Guru tambah soal esai + terbitkan ujian baru
        $this->post(route('guru.ujian.soal.store'), [
            'mata_pelajaran_id' => $pengampu->mata_pelajaran_id,
            'pertanyaan'        => 'Jelaskan definisi limit!',
            'jenis'             => 'esai',
            'kesulitan'         => 'sedang',
            'bobot'             => 20,
        ])->assertRedirect();

        $this->post(route('guru.ujian.store'), [
            'nama'              => 'UH Limit Fungsi',
            'pengampu_kelas_id' => $pengampu->id,
            'jenis'             => 'kuis',
            'durasi_menit'      => 30,
            'mulai_pada'        => now()->subMinutes(5)->format('Y-m-d\TH:i'),
            'selesai_pada'      => now()->addHours(2)->format('Y-m-d\TH:i'),
        ])->assertRedirect();

        // 2. Siswa renders all pages, checks in, submits izin, completes materi, submits tugas, submits CBT, pays bill, reads notif
        $this->actingAs($siswaUser, 'siswa');
        foreach (['siswa.dashboard', 'siswa.presensi', 'siswa.materi', 'siswa.tugas', 'siswa.ujian', 'siswa.nilai', 'siswa.pembayaran', 'siswa.notifikasi'] as $r) {
            $this->get(route($r))->assertOk();
        }

        $this->postJson(route('siswa.presensi.absen'), ['kode' => $kodeSesi])
            ->assertOk()
            ->assertJsonStructure(['message', 'jam']);

        $this->post(route('siswa.presensi.izin'), [
            'jenis'      => 'sakit',
            'tanggal'    => now()->addDay()->toDateString(),
            'keterangan' => 'Sakit flu',
            'surat'      => UploadedFile::fake()->create('surat.pdf', 50, 'application/pdf'),
        ])->assertRedirect();

        // Tandai materi selesai
        $materi = \App\Models\Materi::firstOrFail();
        $this->postJson(route('siswa.materi.selesai', $materi), ['selesai' => true])
            ->assertOk()
            ->assertJson(['ok' => true, 'selesai' => true]);

        // Kumpulkan tugas
        $tugas = \App\Models\Tugas::where('judul', 'Tugas Limit Fungsi')->firstOrFail();
        $this->post(route('siswa.tugas.kumpul', $tugas), [
            'berkas'  => UploadedFile::fake()->create('jawaban.pdf', 100, 'application/pdf'),
            'catatan' => 'Sudah dikerjakan',
        ])->assertRedirect();

        // Kerjakan CBT yang di-seed
        $ujian = Ujian::where('nama', 'Kuis Harian: Fungsi Komposisi')->firstOrFail();
        $this->get(route('siswa.ujian.kerjakan', $ujian))->assertOk();
        $soals = $ujian->soalUjians;
        $jawaban = [];
        foreach ($soals as $s) {
            $jawaban[$s->id] = $s->kunci;
        }
        $this->postJson(route('siswa.ujian.selesai', $ujian), ['jawaban' => $jawaban])
            ->assertOk()
            ->assertJsonPath('nilai', 100);

        // Bayar tagihan via QRIS
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code'        => '201',
                'transaction_id'     => 'tx-qris-001',
                'payment_type'       => 'qris',
                'transaction_status' => 'pending',
                'actions'            => [
                    ['name' => 'generate-qr-code', 'method' => 'GET', 'url' => 'https://api.sandbox.midtrans.com/v2/qris/qr-code'],
                ],
            ], 201),
        ]);
        $tagihan = Tagihan::where('siswa_id', $siswaUser->siswa->id)->where('status', Tagihan::STATUS_BELUM_DIBAYAR)->firstOrFail();
        $this->post(route('siswa.pembayaran.bayar', $tagihan), [
            'metode' => 'qris',
            'bukti'  => UploadedFile::fake()->create('bukti-qris.jpg', 50, 'image/jpeg'),
        ])->assertRedirect();
        $this->assertDatabaseHas('tagihans', ['id' => $tagihan->id, 'status' => Tagihan::STATUS_LUNAS]);

        // Baca semua notifikasi
        $this->postJson(route('siswa.notifikasi.baca-semua'))->assertOk();
        $this->assertEquals(0, Notifikasi::where('user_id', $siswaUser->id)->whereNull('dibaca_pada')->count());

        // 3. Guru grades tugas, approves izin, saves rekap nilai & exports CSV
        $this->actingAs($guruUser, 'guru');
        $pengumpulan = \App\Models\PengumpulanTugas::where('tugas_id', $tugas->id)->firstOrFail();
        $this->put(route('guru.tugas.nilai', $pengumpulan), [
            'nilai'       => 92,
            'umpan_balik' => 'Bagus!',
        ])->assertRedirect();
        $this->assertDatabaseHas('pengumpulan_tugas', ['id' => $pengumpulan->id, 'nilai' => 92, 'status' => 'dinilai']);

        $izin = \App\Models\PengajuanIzin::where('siswa_id', $siswaUser->siswa->id)->firstOrFail();
        $this->patch(route('guru.presensi.izin.keputusan', $izin), ['status' => 'disetujui'])->assertRedirect();
        $this->assertDatabaseHas('pengajuan_izins', ['id' => $izin->id, 'status' => 'disetujui']);

        $this->post(route('guru.nilai.simpan', $pengampu), [
            'formatif'  => 20,
            'sumatif'   => 40,
            'tugas'     => 25,
            'kehadiran' => 15,
            'kktp'      => 75,
        ])->assertRedirect();
        $this->get(route('guru.nilai.ekspor', $pengampu))->assertOk();
    }

    public function test_admin_spp_session_midtrans_va_webhook_and_verification_flow(): void
    {
        Storage::fake('local');
        config([
            'services.midtrans.server_key'    => 'SB-Mid-server-TESTKEY',
            'services.midtrans.client_key'    => 'SB-Mid-client-TESTKEY',
            'services.midtrans.is_production' => false,
            'services.midtrans.auto_lunas'    => false,
        ]);

        $admin     = User::where('role', 'admin')->firstOrFail();
        $siswaUser = User::where('username', '0012345678')->firstOrFail();
        $kelasIpa1 = Kelas::where('nama', 'XI IPA 1')->firstOrFail();
        $tahun     = TahunAjaran::where('aktif', true)->firstOrFail();

        // 1. Admin membuka sesi pembayaran SPP untuk XI IPA 1
        $this->actingAs($admin, 'admin');
        $this->get(route('admin.spp.index'))->assertOk();
        $this->get(route('admin.spp.create'))->assertOk();

        $this->post(route('admin.spp.store'), [
            'judul'           => 'SPP Januari 2027',
            'bulan'           => 1,
            'tahun'           => 2027,
            'tahun_ajaran_id' => $tahun->id,
            'kelas_id'        => $kelasIpa1->id,
            'nominal'         => 400000,
            'jatuh_tempo'     => '2027-01-31',
            'status'          => 'aktif',
        ])->assertRedirect();

        $sesi = SesiSpp::where('judul', 'SPP Januari 2027')->firstOrFail();
        $tagihan = Tagihan::where('sesi_spp_id', $sesi->id)
            ->where('siswa_id', $siswaUser->siswa->id)
            ->firstOrFail();

        $this->assertEquals(Tagihan::STATUS_BELUM_DIBAYAR, $tagihan->status);
        $this->get(route('admin.spp.show', $sesi))->assertOk()->assertSee('Belum Dibayar');

        // 2. Siswa membuat Midtrans Virtual Account BCA (tetap belum_dibayar sampai bayar/unggah bukti)
        Http::fake([
            'https://api.sandbox.midtrans.com/v2/charge' => Http::response([
                'status_code'        => '201',
                'status_message'     => 'Success, Bank Transfer transaction is created',
                'transaction_id'     => 'tx-midtrans-001',
                'payment_type'       => 'bank_transfer',
                'transaction_status' => 'pending',
                'expiry_time'        => '2027-01-10 12:00:00',
                'va_numbers'         => [
                    ['bank' => 'bca', 'va_number' => '1234567890123'],
                ],
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'status_code'        => '200',
                'transaction_id'     => 'tx-midtrans-001',
                'payment_type'       => 'bank_transfer',
                'transaction_status' => 'settlement',
            ], 200),
        ]);

        $this->actingAs($siswaUser, 'siswa');
        $this->get(route('siswa.pembayaran'))
            ->assertOk()
            ->assertSee('Bayar Sekarang')
            ->assertDontSee('Unggah bukti pembayaran')
            ->assertDontSee('Unggah Bukti Bayar');

        $this->post(route('siswa.pembayaran.bukti', $tagihan), [
            'bukti' => UploadedFile::fake()->create('struk-awal.png', 40, 'image/png'),
        ])->assertRedirect()->assertSessionHasErrors('pembayaran');

        $this->post(route('siswa.pembayaran.bayar', $tagihan), [
            'metode' => 'va',
            'bank'   => 'bca',
        ])->assertRedirect()->assertSessionHas('success');

        $this->get(route('siswa.pembayaran'))
            ->assertOk()
            ->assertSee('1234567890123')
            ->assertSee('Unggah bukti pembayaran');

        $tagihan->refresh();
        $pembayaran = Pembayaran::where('tagihan_id', $tagihan->id)->latest()->firstOrFail();
        $this->assertEquals(Tagihan::STATUS_BELUM_DIBAYAR, $tagihan->status);
        $this->assertEquals('1234567890123', $pembayaran->va_number);
        $this->assertEquals('pending', $pembayaran->transaction_status);

        // 3. Siswa unggah bukti bayar -> langsung menjadi Lunas
        $this->post(route('siswa.pembayaran.bukti', $tagihan), [
            'bukti' => UploadedFile::fake()->create('struk-bca.png', 40, 'image/png'),
        ])->assertRedirect();
        $this->assertEquals(Tagihan::STATUS_LUNAS, $tagihan->fresh()->status);

        // 4. Admin melihat rekap sesi (tanpa keterangan Midtrans), dapat menolak -> belum_dibayar, dan webhook settlement -> Lunas
        $this->actingAs($admin, 'admin');
        $this->get(route('admin.spp.show', ['spp' => $sesi->id, 'status' => Tagihan::STATUS_LUNAS]))
            ->assertOk()
            ->assertSee('1234567890123')
            ->assertDontSee('Midtrans:')
            ->assertDontSee('Menunggu Verifikasi');

        // Tolak -> kembali ke belum_dibayar
        $this->post(route('admin.spp.verifikasi', $tagihan), [
            'keputusan'     => 'tolak',
            'catatan_admin' => 'Nominal transfer kurang.',
        ])->assertRedirect();
        $this->assertEquals(Tagihan::STATUS_BELUM_DIBAYAR, $tagihan->fresh()->status);

        // Siswa buat VA lagi lalu webhook Midtrans settlement -> langsung Lunas
        $this->actingAs($siswaUser, 'siswa');
        $this->post(route('siswa.pembayaran.bayar', $tagihan), [
            'metode' => 'va',
            'bank'   => 'bca',
        ])->assertRedirect();
        $pembayaran2 = Pembayaran::where('tagihan_id', $tagihan->id)->latest()->firstOrFail();

        $this->postJson(route('midtrans.notification'), [
            'order_id'           => $pembayaran2->order_id,
            'status_code'        => '200',
            'gross_amount'       => '400000.00',
            'signature_key'      => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertForbidden();

        $validSig = hash('sha512', $pembayaran2->order_id . '200' . '400000.00' . 'SB-Mid-server-TESTKEY');
        $this->postJson(route('midtrans.notification'), [
            'order_id'           => $pembayaran2->order_id,
            'status_code'        => '200',
            'gross_amount'       => '400000.00',
            'signature_key'      => $validSig,
            'transaction_id'     => 'tx-midtrans-001',
            'payment_type'       => 'bank_transfer',
            'transaction_status' => 'settlement',
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertEquals(Tagihan::STATUS_LUNAS, $tagihan->fresh()->status);

        // 5. Halaman siswa berstatus Lunas dan tidak menampilkan fitur unduh kuitansi maupun Menunggu Verifikasi
        $this->actingAs($siswaUser, 'siswa');
        $this->get(route('siswa.pembayaran'))
            ->assertOk()
            ->assertSee('Lunas')
            ->assertDontSee('Menunggu Verifikasi')
            ->assertDontSee('Unduh kuitansi');
    }
}
