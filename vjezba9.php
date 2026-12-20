<?php
// TSD-4RT | TVOJI_INICIJALI | 20.12.2026
// vjezba9.php — Blok 9: vlastite funkcije (A, B, C2 provjera, razine 2 i 3)
require_once __DIR__ . "/dijelovi/funkcije.php";
require_once __DIR__ . "/podaci/usluge.php";      // niz $usluge (podaci/usluge.php)

// ===== A1 =====
function kvadrat($broj) {
    return $broj * $broj;
}

// ===== A2: ZAMIJENI ovim funkcijama a() i b() iz svog zadatka (ovdje je samo primjer) =====
function a($x) { echo $x * 2; }       // ispisuje, ne vraća ništa (null)
function b($x) { return $x * 2; }     // vraća vrijednost

// ===== B1 =====
function ukupnoSPdv($cijena, $stopa = 0.25) {
    return $cijena * (1 + $stopa);
}

function trajanje($minute) {
    $sati = intdiv($minute, 60);
    $ostatak = $minute % 60;
    if ($sati == 0) {
        return $ostatak . " min";
    }
    return $sati . " h " . $ostatak . " min";
}

// ===== B2: ZAMIJENI svojom funkcijom iz zadatka (ovdje je samo primjer) =====
function povecaj($brojac) {
    $brojac++;
    return $brojac;
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
<meta charset="UTF-8">
<title>Vježba 9 — vlastite funkcije</title>
<style>
 body { font-family: Arial, sans-serif; max-width: 860px; margin: 30px auto; padding: 0 16px; line-height: 1.5; }
 h2 { border-bottom: 2px solid #10b981; padding-bottom: 4px; margin-top: 40px; }
 table { border-collapse: collapse; margin: 10px 0; }
 td, th { border: 1px solid #999; padding: 6px 12px; text-align: left; }
 pre { background: #f1f5f9; padding: 12px; overflow-x: auto; }
</style>
</head>
<body>
<h1>Vježba 9 — vlastite funkcije</h1>

<h2>A1 — Prva funkcija</h2>
<p>kvadrat(7) = <?php echo kvadrat(7); ?></p>
<p>kvadrat(kvadrat(2)) = <?php echo kvadrat(kvadrat(2)); ?></p>
<p>formatirajCijenu(1234.5) = <?php echo formatirajCijenu(1234.5); ?></p>

<h2>A2 — echo ili return</h2>
<p>Funkcije a() i b() ovdje su primjer; zamijeni ih svojima iz zadatka.</p>
<table>
<tr><th>Izraz</th><th>Rezultat</th></tr>
<tr><td>b(5) + 1</td><td><?php echo b(5) + 1; ?></td></tr>
<tr><td>što na stranici ispiše a(5);</td><td><?php a(5); ?></td></tr>
<tr><td>$r = a(5); var_dump($r);</td><td><?php $r = a(5); echo " → "; var_dump($r); ?></td></tr>
<tr><td>b(b(3))</td><td><?php echo b(b(3)); ?></td></tr>
</table>
<p>a() ispisuje na mjestu poziva i vraća null, a b() vraća vrijednost, pa se s njom može računati.</p>

<h2>B1 — Više parametara i zadana vrijednost</h2>
<p>ukupnoSPdv(100) = <?php echo ukupnoSPdv(100); ?></p>
<p>ukupnoSPdv(100, 0.13) = <?php echo ukupnoSPdv(100, 0.13); ?></p>
<p>trajanje(135) = <?php echo trajanje(135); ?></p>
<p>trajanje(45) = <?php echo trajanje(45); ?></p>

<h2>B2 — Doseg varijabli</h2>
<?php $brojac = 5; ?>
<p>povecaj($brojac) = <?php echo povecaj($brojac); ?></p>
<p>$brojac izvan funkcije = <?php echo $brojac; ?></p>
<p>$brojac se nije promijenio jer funkcija dobije KOPIJU vrijednosti (parametar je lokalna varijabla),
pa povećanje vrijedi samo unutar funkcije. Rezultat se vraća s return.</p>

<h2>C2 — Provjera poziva</h2>
<table>
<tr><th>Poziv</th><th>Rezultat</th></tr>
<tr><td>echo formatirajCijenu(1600);</td><td><?php echo formatirajCijenu(1600); ?></td></tr>
<tr><td>echo formatirajCijenu(cijenaSPdv(450));</td><td><?php echo formatirajCijenu(cijenaSPdv(450)); ?></td></tr>
<tr><td>echo zvjezdice(3);</td><td><?php echo zvjezdice(3); ?></td></tr>
<tr><td>var_dump(jeOtvoreno(6, 13));</td><td><?php var_dump(jeOtvoreno(6, 13)); ?></td></tr>
<tr><td>var_dump(jeOtvoreno(5, 15));</td><td><?php var_dump(jeOtvoreno(5, 15)); ?></td></tr>
</table>
<p>Kad bi se stopa PDV-a promijenila: prije je trebalo mijenjati kod na svakom mjestu gdje se računao PDV
(tablica usluga i svi izračuni), a sada na jednom: konstanta PDV u dijelovi/funkcije.php.</p>

<h2>Razina 1 — Pozdrav</h2>
<p>Sada (<?php echo date('G'); ?> h): <?php echo pozdravPremaSatu((int) date('G')); ?></p>
<p>pozdravPremaSatu(9) = <?php echo pozdravPremaSatu(9); ?>,
pozdravPremaSatu(14) = <?php echo pozdravPremaSatu(14); ?>,
pozdravPremaSatu(20) = <?php echo pozdravPremaSatu(20); ?></p>

<h2>Razina 2 — tablicaIzNiza</h2>
<?php
// 1) usluge: u funkciju se šalje niz s odabranim stupcima
$redciUsluga = [];
foreach ($usluge as $u) {
    $redciUsluga[] = ["Usluga" => $u["naziv"], "Bez PDV-a" => formatirajCijenu($u["cijena"]), "S PDV-om" => formatirajCijenu(cijenaSPdv($u["cijena"]))];
}
echo tablicaIzNiza($redciUsluga);

// 2) mišljenja: ISTA funkcija, drugi stupci
require_once __DIR__ . "/podaci.php";
$redciMisljenja = [];
foreach ($misljenja as $m) {
    $redciMisljenja[] = ["Ime" => $m["ime"], "Tvrtka" => $m["tvrtka"], "Ocjena" => zvjezdice($m["ocjena"])];
}
echo tablicaIzNiza($redciMisljenja);
?>
<p>Funkcija mora znati samo oblik podataka: niz nizova u kojem svaki redak ima iste ključeve.
Ne mora znati što su ti podaci, koliko je stupaca ni koliko redaka, ni kako se zovu stupci
(zaglavlje uzima iz ključeva prvog retka).</p>

<h2>Razina 3 — JSON</h2>
<?php
$json = json_encode($usluge, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
<pre><?php echo htmlspecialchars($json); ?></pre>
<?php
file_put_contents(__DIR__ . "/podaci/usluge.json", $json);
$procitano = file_get_contents(__DIR__ . "/podaci/usluge.json");
$niz = json_decode($procitano, true);
$objekt = json_decode($procitano);       // bez drugog argumenta true
?>
<p>Učitano iz datoteke jednako je izvornom nizu: <strong><?php echo $niz == $usluge ? "DA" : "NE"; ?></strong></p>
<p>print_r izvornog niza (prva usluga):</p>
<pre><?php print_r($usluge[0]); ?></pre>
<p>print_r učitanog niza (prva usluga):</p>
<pre><?php print_r($niz[0]); ?></pre>
<p>json_decode bez drugog argumenta true vraća objekte (stdClass), ne nizove:</p>
<pre><?php var_dump($objekt[0]->naziv); echo get_debug_type($objekt[0]); ?></pre>
</body>
</html>
