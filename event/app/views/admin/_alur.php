<?php
/*
 * Alur kerja panitia (diagram di dashboard).
 * PERBARUI DAFTAR INI setiap kali proses bisnis berubah: tiap fase punya langkah instansi
 * dan langkah panitia. Format langkah: [teks, tautan menu admin atau null, catatan cabang (opsional)].
 */
$fase = [
    [
        'judul' => 'Persiapan',
        'kapan' => 'Sebelum registrasi dibuka',
        'instansi' => [],
        'panitia' => [
            ['Isi nama & tanggal kegiatan, batas waktu, 2 kontak WhatsApp, info instansi (hotel, shuttle, dll.), kapasitas kamar', '/admin/pengaturan'],
            ['Isi daftar undangan: nama instansi + provinsi + tanggal (satu per satu atau tempel dari Excel)', '/admin/undangan', 'Daftar kosong → instansi memilih tanggal sendiri'],
            ['Isi link jadwal; unggah materi bila sudah ada', '/admin/konten'],
            ['Hapus data uji coba: Instansi → centang → Hapus yang dicentang (undangan uji di Undangan & tanggal)', '/admin/instansi'],
            ['Bagikan alamat kalcer.agroklimat.id/event ke instansi', null],
            ['Kirim snippet tombol "Beri masukan" ke pengelola 6 modul (dan contoh 👍/👎 ke tim GITA)', '/admin/masukan/bagikan', 'Masukan pengguna umum terus masuk setelah acara'],
        ],
    ],
    [
        'judul' => 'Registrasi',
        'kapan' => 'Sampai batas registrasi',
        'instansi' => [
            ['Registrasi: pilih nama instansi (tanggal otomatis sesuai undangan), maks. 3 peserta, pilih menginap', null, 'Tidak ada di daftar / tanggal tidak sesuai → hubungi panitia'],
            ['Simpan link instansi; buka tab Ringkasan untuk langkah berikutnya', null, 'Link hilang → minta panitia via WhatsApp, panitia kirim ulang link yang sama'],
            ['Gabung grup WhatsApp peserta sesuai tanggal (tombol di halaman berhasil & Ringkasan)', null],
            ['Unggah surat tugas (opsional, PDF maks. 1 MB) di Ringkasan', null],
        ],
        'panitia' => [
            ['Pantau undangan yang belum registrasi; ingatkan via WhatsApp', '/admin/undangan'],
            ['Instansi belum ada di daftar → tambahkan; salah tanggal → Pindah tanggal', '/admin/undangan', 'Sudah registrasi → peserta ikut pindah, kamar & shuttle dibagi ulang (tidak bisa bila sudah ada foto)'],
            ['Pantau pendaftar dan kuota', '/admin/rekap/peserta'],
            ['Instansi minta link → buka detail instansi → Salin / Kirim ke WA PIC (link sama, tidak perlu reset)', '/admin/instansi', 'Hanya bila link bocor → Terbitkan link baru (link lama tidak berlaku)'],
            ['Perlu ubah data instansi → Buka sebagai instansi', '/admin/instansi'],
        ],
    ],
    [
        'judul' => 'Menjelang acara',
        'kapan' => 'Sampai batas ganti peserta',
        'instansi' => [
            ['Ubah, ganti, atau batalkan peserta', null],
            ...(FITUR_KAMAR_SHUTTLE ? [['Lihat kamar & shuttle di tab Ringkasan', null]] : [['Yang menginap: baca info hotel di tab Ringkasan', null]]),
        ],
        'panitia' => [
            ...(FITUR_KAMAR_SHUTTLE ? [
                ['Kamar 1: masukkan nomor kamar dari hotel', '/admin/kamar'],
                ['Kamar 2: tambah tamu panitia/pejabat bila ada → Bagi otomatis → periksa', '/admin/kamar', 'Ubah lewat dropdown; ditolak bila penuh/beda jenis kelamin'],
                ['Kamar 3: publikasikan kamar yang sudah final', '/admin/kamar'],
            ] : []),
            ['Kirim daftar menginap ke hotel', '/admin/rekap/menginap', FITUR_KAMAR_SHUTTLE ? null : 'Kamar diatur hotel; kunci kamar diambil peserta di resepsionis'],
            ...(FITUR_KAMAR_SHUTTLE ? [
                ['Shuttle 1: tambah kendaraan (kapasitas, jam, supir & PIC Shuttle)', '/admin/shuttle'],
                ['Shuttle 2: pilih kendaraan → centang penumpangnya (atau Bagi otomatis)', '/admin/shuttle', 'Satu orang hanya di satu kendaraan; ditolak bila melebihi kapasitas'],
                ['Shuttle 3: publikasikan; kirim manifest ke supir & PIC Shuttle', '/admin/shuttle'],
            ] : [['Umumkan jam shuttle bus Aston → lokasi lewat Info untuk instansi', '/admin/pengaturan']]),
        ],
    ],
    [
        'judul' => 'Hari H',
        'kapan' => '2 & 3 Desember',
        'instansi' => [
            ['Yang menginap: naik shuttle bus dari hotel Aston ke lokasi sesuai jadwal', null],
            ['Unggah foto ber-watermark (tanggal, jam, lokasi) untuk 5 tahap: berangkat → tiba kembali', null],
            ['Coba keenam modul dengan wilayah sendiri, lalu nilai semuanya di form masukan (QR di layar)', null],
        ],
        'panitia' => [
            ...(FITUR_KAMAR_SHUTTLE ? [['Cek penumpang naik sesuai manifest shuttle', '/admin/shuttle']] : []),
            ['Pantau foto per tahap; ingatkan instansi yang belum lengkap via WhatsApp', '/admin/rekap/foto'],
            ['Bagikan tugas praktik 6 modul; tampilkan QR masukan, sisihkan ±5 menit praktik per modul + 15 menit mengisi', '/admin/masukan/bagikan'],
            ['Pantau masukan yang masuk', '/admin/masukan'],
            ['Tempel link folder Google Drive dokumentasi (atau unggah foto) di galeri', '/admin/konten'],
        ],
    ],
    [
        'judul' => 'Reimburse',
        'kapan' => 'Sampai batas upload',
        'instansi' => [
            ['Unggah struk + isi rekening → Ajukan reimburse', null],
            ['Struk terlewat → tambah → Ajukan bukti tambahan', null],
        ],
        'panitia' => [
            ['Periksa tiap struk: setujui (nominal bisa dikoreksi) atau tolak + alasan', '/admin/rekap/reimburse', 'Perlu diperbaiki instansi → Kembalikan ke instansi'],
            ['Tandai diverifikasi', '/admin/rekap/reimburse'],
            ['Catat pembayaran + unggah bukti transfer (bisa dicicil)', '/admin/rekap/reimburse', 'Status otomatis: Dibayar sebagian → Dibayar'],
        ],
    ],
    [
        'judul' => 'Laporan',
        'kapan' => 'Setelah semua lunas',
        'instansi' => [],
        'panitia' => [
            ['Unduh rekap CSV: peserta, menginap, reimburse', '/admin/rekap'],
            ['Unduh rekap masukan (CSV); teruskan ke pengelola modul', '/admin/masukan'],
            ['Unduh ZIP foto & struk per instansi untuk laporan', '/admin/instansi'],
            ['Unggah materi & galeri akhir', '/admin/konten'],
        ],
    ],
];

$langkah = static function (array $s, string $peran): string {
    [$teks, $href] = $s;
    $isi = '<span class="alur-teks">' . h($teks) . ($href ? ' <span class="go" aria-hidden="true">›</span>' : '') . '</span>';
    if (!empty($s[2])) {
        $isi .= '<span class="alur-cabang">↳ ' . h($s[2]) . '</span>';
    }
    return '<li class="alur-step ' . $peran . '">' . ($href ? '<a href="' . h(url($href)) . '">' . $isi . '</a>' : '<div>' . $isi . '</div>') . '</li>';
};
?>
<section class="panel alur" id="alur">
  <h2>Alur kerja panitia</h2>
  <p class="small muted">Urutan proses dari persiapan sampai laporan. Klik langkah panitia untuk membuka menunya.</p>
  <div class="alur-legend small"><span class="chip-i">Instansi</span><span class="chip-p">Panitia</span><span>↳ cabang / pengecualian</span></div>
  <div class="alur-cols small" aria-hidden="true"><span>Fase</span><span>Instansi</span><span>Panitia</span></div>
  <ol class="alur-fase">
    <?php foreach ($fase as $i => $f): ?>
      <li class="fase">
        <div class="fase-head"><span class="fase-num"><?= $i + 1 ?></span><span><b><?= h($f['judul']) ?></b><span class="small muted"><?= h($f['kapan']) ?></span></span></div>
        <div class="lane lane-i" aria-label="Instansi">
          <?php if ($f['instansi']): ?><ol><?php foreach ($f['instansi'] as $s) { echo $langkah($s, 'i'); } ?></ol>
          <?php else: ?><span class="lane-kosong">—</span><?php endif; ?>
        </div>
        <div class="lane lane-p" aria-label="Panitia">
          <ol><?php foreach ($f['panitia'] as $s) { echo $langkah($s, 'p'); } ?></ol>
        </div>
      </li>
    <?php endforeach; ?>
  </ol>
</section>
