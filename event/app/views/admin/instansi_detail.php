<?php /** @var array $inst @var array $byDate @var array $foto @var array $biaya @var array $riwayat @var ?array $newLink */
$kode = kode_instansi((int) $inst['id']);
$names = [];
foreach ($byDate as $list) { foreach ($list as $p) { $names[$p['id']] = $p['nama']; } }
$tot = reimburse_totals((int) $inst['id']);
$bayar = rows('SELECT * FROM pembayaran WHERE instansi_id = ? ORDER BY tanggal, id', [$inst['id']]);
$st = $inst['reimburse_status'];
$waHp = preg_replace('/^0/', '62', ltrim($inst['hp'], '+'));
?>
<p class="small"><a href="<?= h(url('/admin/instansi')) ?>">Semua instansi</a></p>
<div class="panel-head">
  <h1 style="margin:0"><?= h($inst['nama']) ?> <span class="kode"><?= h($kode) ?></span></h1>
  <div class="actions" style="margin:0">
    <form method="post" action="<?= h(url('/admin/instansi/' . $inst['id'] . '/buka')) ?>"><?= csrf_field() ?><button class="btn small secondary">Buka sebagai instansi</button></form>
    <a class="btn small secondary" href="<?= h(url('/admin/instansi/' . $inst['id'] . '/evidence.zip')) ?>">Unduh ZIP bukti</a>
  </div>
</div>
<p class="muted"><?= h(wilayah($inst)) ?>. PIC <?= h($inst['koordinator']) ?>, <a href="https://wa.me/<?= h($waHp) ?>" target="_blank" rel="noopener"><?= h($inst['hp']) ?></a><?= $inst['email'] ? ', ' . h($inst['email']) : '' ?>. Registrasi <?= h(tgl_jam($inst['created_at'])) ?>.</p>
<p class="small" style="margin-top:-6px">Surat tugas: <?= $inst['surat_tugas'] ? '<a href="' . h(url('/file/s/' . $inst['id'])) . '" target="_blank" rel="noopener">Lihat PDF</a> <span class="muted">(' . h($inst['surat_tugas_nama'] ?: 'surat tugas') . ', ' . h(tgl_jam($inst['surat_tugas_at'])) . ')</span>' : '<span class="muted">belum diunggah (opsional)</span>' ?></p>

<?php if ($newLink): ?>
  <div class="panel" style="border-color:var(--deep)">
    <h2>Link baru untuk <?= h($inst['nama']) ?></h2>
    <p>Link lama sudah tidak berlaku. <?= $newLink['mailed'] ? 'Link juga sudah dikirim ke ' . h($inst['email']) . '.' : 'Kirimkan link ini ke PIC instansi.' ?></p>
    <div class="linkbox"><input id="newlink" type="text" readonly value="<?= h($newLink['link']) ?>"><button class="btn deep" type="button" data-copy="#newlink">Salin link</button></div>
    <a class="btn secondary" href="https://wa.me/<?= h($waHp) ?>?text=<?= h(rawurlencode('Link instansi ' . $inst['nama'] . ' untuk ' . setting('nama_kegiatan') . ': ' . $newLink['link'])) ?>" target="_blank" rel="noopener">Kirim ke WA PIC instansi</a>
  </div>
<?php endif; ?>

<div class="grid2">
  <?php foreach ($byDate as $d => $list): if (!$list) { continue; } ?>
    <section class="panel">
      <h2><?= h(tgl($d, true)) ?></h2>
      <ul class="people">
        <?php foreach ($list as $p): ?>
          <li class="<?= $p['aktif'] ? '' : 'replaced' ?>">
            <div class="who"><b><?= h($p['nama']) ?></b>
              <?php if ($p['aktif']): ?><?= $p['menginap'] ? '<span class="badge inap">Menginap</span>' : '<span class="badge muted">Tidak menginap</span>' ?>
              <?php else: ?><span class="badge muted"><?= $p['diganti_oleh'] ? 'Diganti oleh ' . h($names[$p['diganti_oleh']] ?? '-') : 'Batal ikut' ?></span><?php endif; ?>
            </div>
            <div class="meta"><?= h(implode(' · ', array_filter([$p['jabatan'], $p['nip'] ? 'NIP ' . $p['nip'] : null, $p['jk'] === 'L' ? 'Laki-laki' : 'Perempuan', $p['hp']]))) ?></div>
            <form method="post" action="<?= h(url('/admin/peserta/' . $p['id'] . '/hapus')) ?>" data-confirm="Hapus permanen <?= h($p['nama']) ?>? <?= FITUR_KAMAR_SHUTTLE ? 'Kamar & shuttle-nya ikut dilepas. ' : '' ?>(Bila orangnya hanya batal ikut, minta instansi memakai Batal ikut.)"><?= csrf_field() ?><button class="linkbtn danger-link small">Hapus peserta</button></form>
          </li>
        <?php endforeach; ?>
      </ul>
    </section>
  <?php endforeach; ?>
</div>

<section class="panel">
  <h2>Foto kegiatan</h2>
  <?php if (!$foto): ?><p class="muted">Belum ada foto.</p><?php endif; ?>
  <?php foreach ($foto as $d => $tahapList): ?>
    <h3 style="margin-top:14px"><?= h(tgl($d, true)) ?></h3>
    <?php foreach (TAHAP as $key => $label): if (empty($tahapList[$key])) { continue; } ?>
      <p class="small" style="margin:10px 0 6px"><b><?= h($label) ?></b></p>
      <div class="thumbs">
        <?php foreach ($tahapList[$key] as $f): ?>
          <figure class="thumb">
            <a href="<?= h(url('/file/e/' . $f['id'])) ?>" target="_blank" rel="noopener"><img src="<?= h(url('/file/e/' . $f['id'])) ?>" alt="Foto <?= h($label) ?>" loading="lazy"></a>
            <figcaption><?= $f['exif_ok'] ? 'Foto: ' . h(tgl_jam($f['taken_at'])) : '<span class="badge warn">tanpa timestamp kamera</span>' ?><br>Diunggah: <?= h(tgl_jam($f['uploaded_at'])) ?>
              <?php if ($f['lat'] !== null): ?><br><a href="https://maps.google.com/?q=<?= h($f['lat'] . ',' . $f['lon']) ?>" target="_blank" rel="noopener">Lokasi</a><?php endif; ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  <?php endforeach; ?>
</section>

<section class="panel" id="reimburse">
  <div class="panel-head"><h2>Reimburse</h2><span class="badge <?= h($inst['reimburse_status']) ?>"><?= h(STATUS_REIMBURSE[$inst['reimburse_status']]) ?></span></div>
  <div class="totals"><span>Diajukan <b><?= h(rupiah($tot['diajukan'])) ?></b></span><span>Disetujui <b><?= h(rupiah($tot['disetujui'])) ?></b></span>
    <span>Dibayar <b><?= h(rupiah($tot['dibayar'])) ?></b></span><?php if (in_array($st, ['diverifikasi', 'sebagian'], true)): ?><span>Sisa <b><?= h(rupiah($tot['sisa'])) ?></b></span><?php endif; ?>
    <span>Rekening: <?= $inst['no_rek'] ? h($inst['bank'] . ' ' . $inst['no_rek'] . ' a.n. ' . $inst['atas_nama']) : '<span class="muted">belum diisi</span>' ?></span>
    <details class="inline-edit"><summary>Ubah rekening</summary>
      <form method="post" action="<?= h(url('/admin/instansi/' . $inst['id'] . '/rekening')) ?>" class="inline-form" style="margin-top:8px"><?= csrf_field() ?>
        <input type="text" name="atas_nama" value="<?= h($inst['atas_nama']) ?>" placeholder="Atas nama" aria-label="Atas nama" required>
        <input type="text" name="bank" value="<?= h($inst['bank']) ?>" placeholder="Bank" aria-label="Bank" required style="width:7rem">
        <input type="text" name="no_rek" value="<?= h($inst['no_rek']) ?>" placeholder="Nomor rekening" aria-label="Nomor rekening" inputmode="numeric" required>
        <button class="btn small secondary">Simpan</button>
      </form>
    </details></div>
  <?php if (!$biaya): ?><p class="muted">Belum ada bukti biaya.</p><?php else: ?>
  <div class="table-wrap"><table>
    <thead><tr><th>Bukti</th><th class="num">Nominal</th><th>Verifikasi</th></tr></thead>
    <tbody>
    <?php foreach ($biaya as $b): ?>
      <tr>
        <td><b><?= h(JENIS_BIAYA[$b['jenis']]) ?></b>, <?= h(tgl_pendek($b['tanggal'])) ?><?= $b['keterangan'] ? '<br>' . h($b['keterangan']) : '' ?><br>
          <a href="<?= h(url('/file/b/' . $b['id'])) ?>" target="_blank" rel="noopener">Lihat struk</a> <span class="muted small">(<?= h(tgl_jam($b['created_at'])) ?>)</span></td>
        <td class="num"><?= $b['jenis'] === 'pendukung' ? '<span class="muted small">tanpa nominal</span>' : ($b['status'] === 'ditolak' ? '<s class="muted">' . h(rupiah($b['nominal'])) . '</s><br><span class="small muted">ditolak, tidak dihitung</span>' : h(rupiah($b['nominal']))) ?></td>
        <td>
          <form method="post" action="<?= h(url('/admin/biaya/' . $b['id'])) ?>" class="fields" style="gap:8px"><?= csrf_field() ?>
            <div class="choices">
              <?php foreach (['menunggu' => 'Menunggu', 'disetujui' => 'Setujui', 'ditolak' => 'Tolak'] as $k => $l): ?>
                <label class="choice"><input type="radio" name="status" value="<?= h($k) ?>" <?= $b['status'] === $k ? 'checked' : '' ?>><span><?= h($l) ?></span></label>
              <?php endforeach; ?>
            </div>
            <label class="field"><span class="small">Nominal disetujui <small>(kosongkan = sesuai struk)</small></span><input type="text" name="nominal_disetujui" inputmode="numeric" value="<?= h($b['nominal_disetujui'] ?? '') ?>"></label>
            <label class="field"><span class="small">Catatan untuk instansi</span><input type="text" name="catatan" value="<?= h($b['catatan']) ?>" maxlength="255"></label>
            <div><button class="btn small deep">Simpan</button></div>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
  <?php $aksi = url('/admin/instansi/' . $inst['id'] . '/reimburse'); ?>
  <div class="reimburse-actions">
    <?php if ($st === 'draft'): ?>
      <p class="muted" style="margin:0"><b>Belum diajukan.</b> Menunggu instansi menekan <i>Ajukan reimburse</i>. Struk bisa diperiksa lebih dulu.</p>
    <?php elseif ($st === 'diajukan'): ?>
      <p style="margin:0 0 10px"><b><?= $bayar ? 'Bukti tambahan diajukan instansi.' : 'Diajukan instansi.' ?></b> Periksa setiap struk berstatus Menunggu di atas, lalu verifikasi<?= $bayar ? '; pembayaran sebelumnya tetap dihitung dan sisanya bisa ditransfer' : '' ?>. Bila ada yang perlu diperbaiki instansi, kembalikan dengan alasan.</p>
      <div class="actions" style="margin-top:0">
        <form method="post" action="<?= h($aksi) ?>"><?= csrf_field() ?><input type="hidden" name="aksi" value="verifikasi"><button class="btn small deep">Tandai diverifikasi (<?= h(rupiah($tot['disetujui'])) ?>)</button></form>
      </div>
    <?php elseif ($st === 'diverifikasi' || $st === 'sebagian'): ?>
      <p style="margin:0 0 10px"><b><?= $st === 'sebagian' ? 'Dibayar sebagian.' : 'Diverifikasi.' ?></b> Catat setiap transfer beserta buktinya. Status menjadi <i>Dibayar</i> otomatis saat total transfer mencapai <?= h(rupiah($tot['disetujui'])) ?>.</p>
    <?php else: ?>
      <p style="margin:0"><b>Lunas.</b> Total <?= h(rupiah($tot['dibayar'])) ?> sudah ditransfer<?= $inst['dibayar_at'] ? ' (' . h(tgl_jam($inst['dibayar_at'])) . ')' : '' ?>.</p>
    <?php endif; ?>
  </div>

  <?php if ($bayar || in_array($st, ['diverifikasi', 'sebagian', 'dibayar'], true)): ?>
    <h3 style="margin-top:18px">Pembayaran</h3>
    <?php if ($bayar): ?>
      <div class="table-wrap"><table>
        <thead><tr><th>Tanggal transfer</th><th class="num">Nominal</th><th>Bukti transfer</th><th>Catatan</th><th>Dicatat</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($bayar as $p): ?>
          <tr><td><?= h(tgl($p['tanggal'])) ?></td><td class="num"><b><?= h(rupiah($p['nominal'])) ?></b></td>
            <td><a href="<?= h(url('/file/t/' . $p['id'])) ?>" target="_blank" rel="noopener">Lihat bukti</a></td>
            <td class="small"><?= h($p['catatan']) ?></td><td class="small"><?= h($p['oleh']) ?>, <?= h(tgl_jam($p['created_at'])) ?></td>
            <td><form method="post" action="<?= h(url('/admin/bayar/' . $p['id'] . '/hapus')) ?>" data-confirm="Hapus catatan pembayaran <?= h(rupiah($p['nominal'])) ?> ini?"><?= csrf_field() ?><button class="linkbtn danger-link small">Hapus</button></form></td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    <?php else: ?><p class="muted small">Belum ada pembayaran.</p><?php endif; ?>
    <?php if (in_array($st, ['diverifikasi', 'sebagian'], true)): ?>
      <form method="post" enctype="multipart/form-data" action="<?= h(url('/admin/instansi/' . $inst['id'] . '/bayar')) ?>" class="panel" style="margin:14px 0 0;background:var(--paper)"><?= csrf_field() ?>
        <h3 style="margin-top:0">Catat pembayaran</h3>
        <div class="fields three">
          <label class="field"><span>Tanggal transfer</span><input type="date" name="tanggal" value="<?= h(date('Y-m-d')) ?>" required></label>
          <label class="field"><span>Nominal (Rp) <small>(sisa <?= h(rupiah($tot['sisa'])) ?>)</small></span><input type="text" name="nominal" inputmode="numeric" value="<?= (int) $tot['sisa'] ?>" required></label>
          <label class="field"><span>Bukti transfer <small>(foto/PDF)</small></span><input type="file" name="bukti" accept="image/*,application/pdf" required></label>
        </div>
        <label class="field" style="margin-top:12px"><span>Catatan <small>(opsional, tampil di instansi)</small></span><input type="text" name="catatan" maxlength="255" placeholder="mis. Termin 1"></label>
        <div class="actions"><button class="btn small deep">Simpan pembayaran</button></div>
      </form>
    <?php endif; ?>
  <?php endif; ?>

  <form method="post" action="<?= h($aksi) ?>" style="margin-top:18px"><?= csrf_field() ?>
    <label class="field"><span>Catatan panitia <small>(tampil di halaman instansi; wajib saat mengembalikan)</small></span><input type="text" name="catatan" value="<?= h($inst['catatan_panitia']) ?>" maxlength="255"></label>
    <div class="actions">
      <button class="btn small secondary" name="aksi" value="catatan">Simpan catatan</button>
      <?php if ($st === 'diajukan' || ($st === 'diverifikasi' && !$bayar)): ?>
        <button class="btn small danger" name="aksi" value="kembalikan" onclick="return confirm('Kembalikan reimburse ke instansi untuk diperbaiki?')">Kembalikan ke instansi</button>
      <?php endif; ?>
      <?php if ($st === 'diverifikasi' && !$bayar): ?>
        <button class="btn small secondary" name="aksi" value="batal_verifikasi">Batalkan verifikasi</button>
      <?php endif; ?>
    </div>
  </form>
</section>

<div class="grid2">
  <section class="panel">
    <h2>Link instansi</h2>
    <?php $linkSimpan = instansi_link_tersimpan($inst); ?>
    <?php if ($linkSimpan): ?>
      <p class="small muted">Instansi kehilangan link? Kirim ulang link yang sama; link di WhatsApp rombongan tetap berlaku.</p>
      <div class="linkbox"><input id="link-simpan" type="text" readonly value="<?= h($linkSimpan) ?>" aria-label="Link instansi"><button class="btn small deep" type="button" data-copy="#link-simpan">Salin</button></div>
      <a class="btn small secondary" href="https://wa.me/<?= h($waHp) ?>?text=<?= h(rawurlencode('Link instansi ' . $inst['nama'] . ' untuk ' . setting('nama_kegiatan') . ': ' . $linkSimpan)) ?>" target="_blank" rel="noopener">Kirim ke WA PIC instansi</a>
      <p class="small muted" style="margin:14px 0 6px">Terbitkan link baru <b>hanya bila link bocor</b> ke pihak lain; link lama langsung tidak berlaku.</p>
    <?php else: ?>
      <p class="small muted">Link instansi ini terdaftar sebelum fitur simpan link ada, jadi belum bisa ditampilkan. Terbitkan link baru sekali; setelah itu link selalu bisa dilihat dan dikirim ulang di sini.</p>
    <?php endif; ?>
    <form method="post" action="<?= h(url('/admin/instansi/' . $inst['id'] . '/link')) ?>" data-confirm="Terbitkan link baru? Link lama tidak akan berlaku lagi."><?= csrf_field() ?><button class="btn small <?= $linkSimpan ? 'danger' : 'secondary' ?>">Terbitkan link baru</button></form>
    <h3 style="margin-top:22px">Hapus instansi</h3>
    <p class="small muted">Menghapus instansi beserta peserta, foto, dan bukti biayanya. Tidak bisa dibatalkan.</p>
    <form method="post" action="<?= h(url('/admin/instansi/' . $inst['id'] . '/hapus')) ?>" class="actions"><?= csrf_field() ?>
      <label class="field" style="flex:1 1 180px"><span class="small">Ketik <?= h($kode) ?> untuk konfirmasi</span><input type="text" name="konfirmasi" autocomplete="off"></label>
      <button class="btn small danger" style="align-self:flex-end">Hapus instansi</button>
    </form>
  </section>
  <section class="panel">
    <h2>Riwayat</h2>
    <?php if (!$riwayat): ?><p class="muted">Belum ada.</p><?php endif; ?>
    <ul class="activity" tabindex="0" aria-label="Riwayat, gulir untuk melihat lebih banyak">
      <?php foreach ($riwayat as $r): ?><li><?= h($r['keterangan']) ?><span class="meta"><?= h(tgl_jam($r['created_at'])) ?> · <?= h($r['oleh']) ?></span></li><?php endforeach; ?>
    </ul>
  </section>
</div>
