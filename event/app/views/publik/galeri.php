<?php /** @var array $albums @var array $drive */ ?>
<h1>Galeri kegiatan</h1>
<p class="lead">Dokumentasi <?= h(setting('nama_kegiatan')) ?>.<?= $albums ? ' Klik foto untuk melihat ukuran penuh.' : '' ?></p>
<?php foreach ($drive as $d): $fid = drive_folder_id($d['link']); ?>
  <section class="panel album drive-album">
    <div class="panel-head">
      <h2><?= h($d['judul']) ?></h2>
      <a class="btn small" href="<?= h($d['link']) ?>" target="_blank" rel="noopener">Buka di Google Drive ↗</a>
    </div>
    <?php if ($fid): ?>
      <iframe class="drive-embed" src="https://drive.google.com/embeddedfolderview?id=<?= h($fid) ?>#grid" title="Foto <?= h($d['judul']) ?>" loading="lazy"></iframe>
      <p class="small muted" style="margin:8px 0 0">Klik foto untuk membuka di Google Drive. Untuk mengunduh, buka foldernya lalu pilih <b>Download</b>.</p>
    <?php endif; ?>
  </section>
<?php endforeach; ?>
<?php if (!$albums && !$drive): ?><section class="panel"><p class="muted" style="margin:0">Belum ada foto. Dokumentasi akan diunggah panitia setelah kegiatan.</p></section><?php endif; ?>
<?php foreach ($albums as $album => $fotos): ?>
  <section class="panel album">
    <div class="panel-head">
      <h2><?= h($album) ?></h2>
      <span class="inline-actions small"><span class="muted"><?= count($fotos) ?> foto</span>
        <a href="<?= h(url('/galeri/unduh?album=' . rawurlencode($album))) ?>">Unduh semua (ZIP)</a></span>
    </div>
    <div class="gallery">
      <?php foreach ($fotos as $g): ?>
        <a href="<?= h(url('/media/g/' . $g['id'])) ?>" target="_blank" rel="noopener"><img src="<?= h(url('/media/g/' . $g['id'] . '/thumb')) ?>" alt="<?= h($g['caption'] ?: $album) ?>" loading="lazy"></a>
      <?php endforeach; ?>
    </div>
  </section>
<?php endforeach; ?>
