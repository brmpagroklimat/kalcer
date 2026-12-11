<?php /** @var array $materi @var array $albums @var array $jadwal (link/file) */ ?>
<h1>Jadwal, materi & galeri</h1>
<p class="lead">Konten ini tampil publik di menu <a href="<?= h(url('/jadwal')) ?>">Jadwal</a>, <a href="<?= h(url('/materi')) ?>">Materi</a>, dan <a href="<?= h(url('/galeri')) ?>">Galeri</a>.</p>

<section class="panel" id="jadwal">
  <h2>Jadwal acara</h2>
  <p class="small muted">Isi link jadwal (mis. Google Docs yang dibagikan "Siapa saja yang memiliki link"). File PDF/gambar boleh ditambahkan sebagai unduhan. Tampil di menu <a href="<?= h(url('/jadwal')) ?>">Jadwal</a>.</p>
  <form method="post" enctype="multipart/form-data" action="<?= h(url('/admin/jadwal')) ?>"><?= csrf_field() ?>
    <div class="fields two">
      <label class="field"><span>Link jadwal</span><input type="url" required name="jadwal_link" value="<?= h($jadwal['link']) ?>" placeholder="https://docs.google.com/document/d/…"></label>
      <label class="field"><span>File jadwal <small>(opsional; PDF/JPG/PNG, maks. 2,5 MB)</small></span><input type="file" name="jadwal_file" accept=".pdf,.jpg,.jpeg,.png" data-max="<?= MAX_MATERI ?>">
        <?php if ($jadwal['file']): ?><small>Sekarang: <a href="<?= h(url('/media/jadwal')) ?>" target="_blank" rel="noopener"><?= h($jadwal['nama']) ?></a>. Pilih file baru untuk mengganti.</small><?php endif; ?></label>
    </div>
    <?php if ($jadwal['file']): ?><label class="check small" style="margin-top:10px"><input type="checkbox" name="hapus_file" value="1"> Hapus file jadwal</label><?php endif; ?>
    <div class="actions"><button class="btn small deep">Simpan jadwal</button></div>
  </form>
</section>

<section class="panel" id="materi">
  <h2>Materi</h2>
  <ul class="files">
    <?php foreach ($materi as $m): ?>
      <li>
        <span class="ftype <?= h($m['ext']) ?>" aria-hidden="true"><?= h(strtoupper($m['ext'])) ?></span>
        <span><b><?= h($m['judul']) ?></b><span class="meta"><?= h($m['nama_file']) ?>, <?= h(ukuran($m['size'])) ?>, diunggah <?= h(tgl_jam($m['created_at'])) ?></span></span>
        <span class="inline-actions">
          <a class="small" href="<?= h(url('/media/m/' . $m['id'])) ?>">Unduh</a>
          <form method="post" action="<?= h(url('/admin/materi/' . $m['id'] . '/hapus')) ?>" data-confirm="Hapus materi &quot;<?= h($m['judul']) ?>&quot;?"><?= csrf_field() ?><button class="linkbtn" style="color:var(--err-ink)">Hapus</button></form>
        </span>
      </li>
    <?php endforeach; ?>
  </ul>
  <?php if (!$materi): ?><p class="muted">Belum ada materi.</p><?php endif; ?>
  <h3 style="margin-top:20px">Tambah materi</h3>
  <form method="post" enctype="multipart/form-data" action="<?= h(url('/admin/materi')) ?>"><?= csrf_field() ?>
    <div class="fields two">
      <label class="field"><span>Judul</span><input type="text" name="judul" maxlength="200" required placeholder="Paparan Kepala BRMP Agroklimat"></label>
      <label class="field"><span>File</span><input type="file" name="file" required accept=".pdf,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.zip,.jpg,.jpeg,.png,.mp4" data-max="<?= MAX_MATERI ?>">
        <small>PDF, PowerPoint, Word, Excel, ZIP, JPG/PNG, atau MP4. Maksimal 2,5 MB per file.</small></label>
      <label class="field" style="grid-column:1/-1"><span>Keterangan <small>(opsional)</small></span><input type="text" name="deskripsi" maxlength="500"></label>
    </div>
    <div class="actions"><button class="btn deep">Unggah materi</button></div>
  </form>
</section>

<section class="panel" id="galeri">
  <h2>Galeri foto</h2>
  <h3 style="margin-top:6px">Folder Google Drive</h3>
  <p class="small muted" style="margin-top:0">Cukup tempel link folder, tidak perlu mengunggah foto satu per satu. Di Google Drive: klik kanan folder → <b>Bagikan</b> → Akses umum <b>"Siapa saja yang memiliki link"</b> (Pelihat) → <b>Salin link</b>. Isi foldernya tampil di menu <a href="<?= h(url('/galeri')) ?>">Galeri</a>.</p>
  <form method="post" action="<?= h(url('/admin/galeri-drive')) ?>" autocomplete="off"><?= csrf_field() ?>
    <?php $dr = galeri_drive(); $baris = max(2, count($dr) + 1); for ($i = 0; $i < $baris; $i++): $d = $dr[$i] ?? ['judul' => '', 'link' => '']; ?>
      <div class="fields drive-row">
        <label class="field"><span>Judul</span><input type="text" name="drive_judul[]" maxlength="120" value="<?= h($d['judul']) ?>" placeholder="<?= $i === 0 ? 'Hari 1, 2 Desember 2026' : ($i === 1 ? 'Hari 2, 3 Desember 2026' : 'Judul folder') ?>"></label>
        <label class="field"><span>Link folder Google Drive</span><input type="url" name="drive_link[]" value="<?= h($d['link']) ?>" placeholder="https://drive.google.com/drive/folders/…"></label>
      </div>
    <?php endfor; ?>
    <p class="small muted" style="margin:6px 0 0">Kosongkan link untuk menghapus. Perlu folder lagi? Simpan dulu, baris kosong baru akan muncul.</p>
    <div class="actions"><button class="btn small deep">Simpan folder</button></div>
  </form>
  <h3 style="margin-top:22px">Atau unggah foto langsung <small class="muted" style="font-weight:400">(opsional)</small></h3>
  <form class="js-gallery" method="post" enctype="multipart/form-data" action="<?= h(url('/admin/galeri')) ?>"><?= csrf_field() ?>
    <div class="fields two">
      <label class="field"><span>Album</span><input type="text" name="album" list="album-list" maxlength="120" required placeholder="Hari 1, 2 Desember 2026">
        <datalist id="album-list"><?php foreach (array_keys($albums) as $a): ?><option value="<?= h($a) ?>"><?php endforeach; ?></datalist>
        <small>Ketik nama album baru, atau pilih album yang sudah ada.</small></label>
      <label class="field"><span>Foto</span><input type="file" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple required>
        <small>Boleh pilih banyak sekaligus. Foto dikompres otomatis sebelum diunggah, maksimal 2 MB per foto.</small></label>
    </div>
    <div class="actions"><button class="btn deep">Unggah foto</button><span class="upload-status" aria-live="polite"></span></div>
  </form>

  <?php foreach ($albums as $album => $fotos): ?>
    <div class="album" style="margin-top:24px">
      <div class="panel-head"><h3><?= h($album) ?></h3><span class="muted small"><?= count($fotos) ?> foto</span></div>
      <div class="thumbs">
        <?php foreach ($fotos as $g): ?>
          <figure class="thumb">
            <a href="<?= h(url('/media/g/' . $g['id'])) ?>" target="_blank" rel="noopener"><img src="<?= h(url('/media/g/' . $g['id'] . '/thumb')) ?>" alt="" loading="lazy"></a>
            <figcaption><form method="post" action="<?= h(url('/admin/galeri/' . $g['id'] . '/hapus')) ?>" data-confirm="Hapus foto ini dari galeri?"><?= csrf_field() ?><button class="linkbtn">Hapus</button></form></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>
