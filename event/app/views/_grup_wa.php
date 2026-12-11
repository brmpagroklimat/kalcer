<?php /** Ajakan bergabung ke grup WhatsApp peserta sesuai tanggal instansi. @var ?string $tanggal */
$tanggal = $tanggal ?? null;
$grup = $tanggal ? (GRUP_WA[$tanggal] ?? null) : null;
if (!$grup) { return; }
$hari = array_search($tanggal, array_keys(GRUP_WA), true) + 1; ?>
<div class="panel grup-wa">
  <div>
    <h2>Gabung grup WhatsApp peserta</h2>
    <p class="small" style="margin:0">Hari <?= $hari ?>, <?= h(tgl($tanggal, true)) ?>. Info terbaru (jadwal shuttle, perubahan acara) dibagikan panitia di grup ini. Ajak seluruh peserta instansi Anda bergabung.</p>
  </div>
  <a class="btn wa" href="<?= h($grup) ?>" target="_blank" rel="noopener">Gabung grup WhatsApp</a>
</div>
