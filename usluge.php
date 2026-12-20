<?php require_once __DIR__ . "/dijelovi/funkcije.php"; require_once __DIR__ . "/podaci/usluge.php"; ?>
<section class="section" id="usluge">
<div class="container">
<div class="section-heading reveal"><span class="badge">
Naše usluge </span>
<h2>
Sigurnost od infrastrukture do čovjeka.
</h2><p>
Cyber sigurnost nije jedan proizvod. Potrebno je kombinirati tehnologiju, procese, ljude i kontinuirano praćenje rizika. </p></div>
<div class="grid services-grid">
<?php foreach ($usluge as $u): ?>
<article class="service-card reveal"><div class="service-icon"><?php echo $u["ikona"]; ?></div>
<h3><?php echo htmlspecialchars($u["naziv"]); ?></h3>
<p><?php echo htmlspecialchars($u["opis"]); ?></p>
<ul><?php foreach ($u["stavke"] as $stavka): ?><li><?php echo htmlspecialchars($stavka); ?></li><?php endforeach; ?></ul>
</article>
<?php endforeach; ?>
</div>
<div class="cjenik-usluga reveal">
<h3>Cjenik usluga</h3>
<p>Cijene usluga bez PDV-a, iznos PDV-a (<?php echo PDV * 100; ?> %) i ukupna cijena. Demo podaci.</p>
<div class="tablica-wrap">
<table class="tablica-cjenik tablica-usluge">
<thead><tr><th>Usluga</th><th>Opis</th><th class="broj">Bez PDV-a</th><th class="broj">PDV</th><th class="broj">Ukupno</th></tr></thead>
<tbody>
<?php $zbrojUkupno = 0; ?>
<?php foreach ($usluge as $u): ?>
<?php
    $ukupno = cijenaSPdv($u["cijena"]);
    $pdvIznos = $ukupno - $u["cijena"];
    $zbrojUkupno += $ukupno;
?>
<tr>
<td><strong><?php echo htmlspecialchars($u["naziv"]); ?></strong></td>
<td><?php echo htmlspecialchars($u["opis"]); ?></td>
<td class="broj"><?php echo formatirajCijenu($u["cijena"]); ?></td>
<td class="broj"><?php echo formatirajCijenu($pdvIznos); ?></td>
<td class="broj"><?php echo formatirajCijenu($ukupno); ?></td>
</tr>
<?php endforeach; ?>
</tbody></table>
</div>
<p class="zbroj-usluga">Zbroj ukupnih cijena: <strong><?php echo formatirajCijenu($zbrojUkupno); ?></strong> &middot; Broj usluga: <strong><?php echo count($usluge); ?></strong></p>
</div>
<div class="cjenik-odrzavanja reveal">
<h3>Cjenik održavanja računala</h3>
<p><?php echo formatirajCijenu(CIJENA_PO_RACUNALU); ?> po računalu mjesečno. Za <?php echo POPUST_OD_RACUNALA; ?> i više računala cijeli iznos umanjuje se za <?php echo POPUST_POSTOTAK; ?> %.</p>
<table class="tablica-cjenik">
<thead><tr><th>Broj računala</th><th>Mjesečno</th></tr></thead>
<tbody>
<?php redoviCjenika(); ?>
</tbody></table>
</div>
</div>
</section>
