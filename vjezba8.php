<?php
// TSD-4RT | TVOJI_INICIJALI | 20.12.2026
// vjezba8.php — Blok 8: nizovi i foreach (A, B)
require __DIR__ . "/logika.php";
require_once __DIR__ . "/dijelovi/funkcije.php";   // za formatirajCijenu() i hrvatski zapis
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Vježba 8 — nizovi</title>
<style>
 body { font-family: Arial, sans-serif; max-width: 820px; margin: 30px auto; padding: 0 16px; line-height: 1.5; }
 h2 { border-bottom: 2px solid #10b981; padding-bottom: 4px; margin-top: 40px; }
 table { border-collapse: collapse; margin: 10px 0; }
 td, th { border: 1px solid #999; padding: 6px 12px; text-align: left; }
</style>
</head>
<body>
<h1>Vježba 8 — nizovi i foreach</h1>

<h2>A1 — Stvaranje, čitanje i dodavanje</h2>
<?php
$dani = ["ponedjeljak", "utorak", "srijeda", "četvrtak", "petak", "subota", "nedjelja"];

echo "<p>Prvi dan: " . $dani[0] . "</p>";
echo "<p>Zadnji dan: " . $dani[count($dani) - 1] . "</p>";   // indeks zadnjeg iz count, ne upisano 6

echo "<p>Petlja for:</p>";
for ($i = 0; $i < count($dani); $i++) {
    echo $dani[$i] . "<br>";
}
?>

<h2>A2 — Petlja foreach</h2>
<ol>
<?php foreach ($dani as $dan): ?>
  <li><?php echo $dan; ?></li>
<?php endforeach; ?>
</ol>

<h3>Tablica vrijednosti</h3>
<?php
// ZAMIJENI ovaj niz nizom $brojevi iz tvog zadatka (ovdje je samo primjer).
$brojevi = [5, 8, 12, 20, 3];
?>
<table>
<tr><th>Izraz</th><th>Vrijednost</th></tr>
<tr><td>$brojevi[0]</td><td><?php echo $brojevi[0]; ?></td></tr>
<tr><td>$brojevi[1]</td><td><?php echo $brojevi[1]; ?></td></tr>
<tr><td>count($brojevi)</td><td><?php echo count($brojevi); ?></td></tr>
<tr><td>$brojevi[count($brojevi) - 1]</td><td><?php echo $brojevi[count($brojevi) - 1]; ?></td></tr>
<tr><td>$brojevi[2] + $brojevi[3]</td><td><?php echo $brojevi[2] + $brojevi[3]; ?></td></tr>
</table>
<?php
// Provjera: odkomentiraj sljedeći redak, osvježi stranicu i prepiši poruku koju PHP javi.
// echo $brojevi[6];     // PHP 8: Warning: Undefined array key 6
?>

<h2>B1 — Asocijativni niz</h2>
<?php
$tvrtka = [
    "naziv" => "VektorSec",
    "grad" => "Zagreb",
    "godinaOsnutka" => 2015,     // demo podatak — upiši stvarnu
];
echo "<p>" . $tvrtka["naziv"] . " iz grada " . $tvrtka["grad"] . " radi od " . $tvrtka["godinaOsnutka"] . ".</p>";

$tvrtka["email"] = "kontakt@vektorsec.example";
?>
<ul>
<?php foreach ($tvrtka as $kljuc => $vrijednost): ?>
  <li><?php echo $kljuc; ?>: <?php echo $vrijednost; ?></li>
<?php endforeach; ?>
</ul>

<h2>B2 — Niz nizova</h2>
<?php
$usluge = [
    ["naziv" => "Procjena rizika",         "cijena" => 450],
    ["naziv" => "Sigurnosna analiza",      "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika",   "cijena" => 300],
];

$zbroj = 0;
$najskuplja = $usluge[0];       // na početku zapamti prvu
$ispod500 = 0;

foreach ($usluge as $usluga) {
    $zbroj += $usluga["cijena"];
    if ($usluga["cijena"] > $najskuplja["cijena"]) {
        $najskuplja = $usluga;  // zamijeni je skupljom
    }
    if ($usluga["cijena"] < 500) {
        $ispod500++;
    }
}
echo "<p>Zbroj svih cijena: " . formatirajCijenu($zbroj) . "</p>";
echo "<p>Najskuplja usluga: " . $najskuplja["naziv"] . " (" . formatirajCijenu($najskuplja["cijena"]) . ")</p>";
echo "<p>Usluga koje stoje manje od 500 €: " . $ispod500 . "</p>";
?>

<h2>B3 — Funkcije za nizove</h2>
<?php
$ocjene = [4, 5, 3, 5, 2];
$prosjek = array_sum($ocjene) / count($ocjene);
echo "<p>Prosjek ocjena: " . number_format($prosjek, 2, ',', '.') . "</p>";

rsort($ocjene);                 // mijenja sam niz (vraća samo true)
echo "<p>Ocjene silazno: " . implode(", ", $ocjene) . "</p>";

$tehnologije = explode(",", "HTML,CSS,PHP,SQL");
?>
<ul>
<?php foreach ($tehnologije as $t): ?>
  <li><?php echo $t; ?></li>
<?php endforeach; ?>
</ul>

<h3>Rezultati B2 i B3</h3>
<table>
<tr><th>Što</th><th>Rezultat</th></tr>
<tr><td>B2 — zbroj cijena</td><td><?php echo $zbroj; ?></td></tr>
<tr><td>B2 — naziv najskuplje usluge</td><td><?php echo $najskuplja["naziv"]; ?></td></tr>
<tr><td>B2 — broj usluga ispod 500 €</td><td><?php echo $ispod500; ?></td></tr>
<tr><td>B3 — prosjek ocjena</td><td><?php echo number_format($prosjek, 2, ',', '.'); ?></td></tr>
<tr><td>B3 — ocjene silazno (implode)</td><td><?php echo implode(", ", $ocjene); ?></td></tr>
</table>
</body>
</html>
