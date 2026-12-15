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
<h3><?php echo htmlspecialchars($u["naslov"]); ?></h3>
<p><?php echo htmlspecialchars($u["opis"]); ?></p>
<ul><?php foreach ($u["stavke"] as $stavka): ?><li><?php echo htmlspecialchars($stavka); ?></li><?php endforeach; ?></ul>
</article>
<?php endforeach; ?>
</div>
<div class="cjenik-odrzavanja reveal">
<h3>Cjenik održavanja računala</h3>
<p><?php echo eur(CIJENA_PO_RACUNALU); ?> po računalu mjesečno. Za <?php echo POPUST_OD_RACUNALA; ?> i više računala cijeli iznos umanjuje se za <?php echo POPUST_POSTOTAK; ?> %.</p>
<table class="tablica-cjenik">
<thead><tr><th>Broj računala</th><th>Mjesečno</th></tr></thead>
<tbody>
<?php redoviCjenika(); ?>
</tbody></table>
</div>
</div>
</section>
