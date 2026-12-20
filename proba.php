<?php
// TSD-4RT | TVOJI_INICIJALI | 20.12.2026
// proba.php — provjera C1 (iznosi s PDV-om) i pokus Razine 3 (varijabla izvan funkcije)
require __DIR__ . "/logika.php";
require_once __DIR__ . "/dijelovi/funkcije.php";   // formatirajCijenu(), cijenaSPdv()

$usluge = [
    ["naziv" => "Procjena rizika",         "cijena" => 450],
    ["naziv" => "Sigurnosna analiza",      "cijena" => 1280],
    ["naziv" => "Edukacija zaposlenika",   "cijena" => 300],
];
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Proba — C1 i Razina 3</title>
<style>
 body { font-family: Arial, sans-serif; max-width: 820px; margin: 30px auto; padding: 0 16px; line-height: 1.5; }
 h2 { border-bottom: 2px solid #10b981; padding-bottom: 4px; margin-top: 40px; }
 table { border-collapse: collapse; margin: 10px 0; }
 td, th { border: 1px solid #999; padding: 6px 12px; text-align: left; }
</style>
</head>
<body>
<h2>C1 — Provjera iznosa s PDV-om (<?php echo PDV; ?> %)</h2>
<table>
<tr><th>Usluga</th><th>Ukupno s PDV-om</th></tr>
<?php $zbrojC1 = 0; foreach ($usluge as $usluga): $s = cijenaSPdv($usluga["cijena"]); $zbrojC1 += $s; ?>
<tr><td><?php echo $usluga["naziv"] . " (" . $usluga["cijena"] . ")"; ?></td><td><?php echo number_format($s, 2, ',', '.'); ?></td></tr>
<?php endforeach; ?>
<tr><th>Zbroj</th><th><?php echo number_format($zbrojC1, 2, ',', '.'); ?></th></tr>
</table>

<h2>Razina 3 — Pokus: varijabla izvan funkcije</h2>
<?php
require_once __DIR__ . "/podaci/usluge.php";   // globalni $usluge (9 usluga sa stranice)

function brojUsluga($niz) {            // ispravno: niz dolazi kao parametar
    return count($niz);
}
function brojUslugaKrivo() {           // krivo: $usluge unutar funkcije ne postoji
    return count($usluge);
}
echo "<p>Ispravno (parametar): " . brojUsluga($usluge) . " usluga</p>";

// Odkomentiraj sljedeći redak, osvježi stranicu i prepiši poruku:
// echo "<p>Krivo: " . brojUslugaKrivo() . "</p>";
// PHP 8 javlja: Warning: Undefined variable $usluge
//               Fatal error: Uncaught TypeError: count(): Argument #1 ($value) must be of type Countable|array, null given
?>
</body>
</html>
