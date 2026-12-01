<?php /** Info hotel untuk peserta yang menginap (selama pembagian kamar & shuttle oleh panitia dimatikan). @var ?string $tanggal */
$tanggal = $tanggal ?? null; ?>
<div class="hotel-info">
  <p class="hotel-nama"><b><?= h(HOTEL['nama']) ?></b><br><span class="small muted"><?= h(HOTEL['alamat']) ?></span></p>
  <ul class="hotel-poin">
    <li>Peserta yang menginap<?= $tanggal ? ' (malam ' . h(malam_menginap($tanggal)) . ')' : '' ?> <b>langsung menuju hotel</b>. Kunci kamar ada di <b>resepsionis</b>.</li>
    <li>Ke lokasi acara disediakan <b>shuttle bus dari Aston</b>. Informasi keberangkatan akan diinfokan kemudian.</li>
  </ul>
  <a class="btn secondary small" href="<?= h(HOTEL['maps']) ?>" target="_blank" rel="noopener">Buka di Google Maps ↗</a>
</div>
