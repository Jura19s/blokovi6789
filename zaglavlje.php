<header>
<div class="container nav">
<a href="#home" class="logo" aria-label="VektorSec početna stranica">
<div class="logo-icon">
V
</div>
<div>
VektorSec
<small>INFORMATION SECURITY</small>
</div>
</a>
<?php
// TSD-4RT | TVOJI_INICIJALI | 13.10.2026
?>
<?php
// Izbornik je niz: ključ = poveznica (kod jedne stranice sidro #...; kod više datoteka ime datoteke), vrijednost = tekst.
// Novu stavku dodaješ SAMO ovdje, jednim retkom.
$izbornik = [
    "#home"      => "Početna",
    "#misljenja" => "Mišljenja",
    "#usluge"    => "Usluge",
    "#proces"    => "Kako radimo",
    "#tim"       => "Tim",
    "#cjenik"    => "Cjenik",
    "#clanci"    => "Članci",
    "#faq"       => "FAQ",
    "#kontakt"   => "Kontakt",
];
// stranica koja uključuje zaglavlje prije toga postavi $trenutnaStranica (ako nije, nijedna nije aktivna)
if (!isset($trenutnaStranica)) { $trenutnaStranica = ""; }
?>
<nav class="nav-links" id="navLinks">
<?php foreach ($izbornik as $adresa => $tekstPoveznice): ?>
<a href="<?php echo $adresa; ?>"<?php if ($adresa === $trenutnaStranica) { echo ' class="aktivna"'; } ?>><?php echo $tekstPoveznice; ?></a>
<?php endforeach; ?>
</nav>
<div class="nav-actions">
<a
href="tel:+38514862040"
class="nav-phone"
>
+385 1 4862 040
</a>
<a
href="#kontakt"
class="btn btn-primary"
>
Zatraži procjenu
</a>
<button
class="mobile-toggle"
id="mobileToggle"
aria-label="Otvori izbornik"
aria-expanded="false"
>
☰
</button>
</div>
</div>
</header>