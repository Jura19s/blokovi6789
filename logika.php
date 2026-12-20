<?php
// logika.php — PHP logika (funkcije i izračuni); podaci su u podaci.php, HTML u index.php
require __DIR__ . "/podaci.php";
date_default_timezone_set('Europe/Zagreb');

// ===== Radno vrijeme =====
$dan = (int) date('N');   // 1 = ponedjeljak ... 7 = nedjelja
$sat = (int) date('G');   // 0-23

if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $poruka = "Otvoreno — radimo do 16:00"; $klasa = "otvoreno";
} elseif ($dan == 6 && $sat >= 9 && $sat < 13) {
    $poruka = "Otvoreno — radimo do 13:00"; $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno"; $klasa = "zatvoreno";
}

// ===== Cjenik održavanja =====
function eur($iznos) { return number_format($iznos, 2, ',', '.') . " €"; }  // 1.234,50 €

function redoviCjenika() {
    for ($n = 5; $n <= 50; $n += 5) {
        $iznos = $n * CIJENA_PO_RACUNALU;
        $imaPopust = $n >= POPUST_OD_RACUNALA;
        if ($imaPopust) { $iznos = $iznos * (1 - POPUST_POSTOTAK / 100); }
        echo "<tr" . ($imaPopust ? ' class="popust"' : '') . "><td>$n</td><td>" . eur($iznos) . "</td></tr>\n";
    }
}

function zvjezdice($ocjena) {
    for ($i = 1; $i <= 5; $i++) { echo $i <= $ocjena ? "★" : "☆"; }
}

// ===== Izbornici u obrascu =====
function opcijeZaposlenika() {
    for ($i = 10; $i <= 200; $i += 10) { echo "<option value=\"$i\">$i</option>\n"; }
}

function opcijeGodina() {
    for ($g = (int) date('Y'); $g >= 1990; $g--) { echo "<option value=\"$g\">$g</option>\n"; }
}

// ===== PDV =====
// Vlastita funkcija: prima cijenu bez PDV-a, VRAĆA cijenu s PDV-om (return).
function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV / 100);
}

// ===== Mišljenja klijenata =====
// Prosjek ocjena iz niza nizova (array_column izvuče samo stupac "ocjena"); jedna decimala, hrvatski zapis.
function prosjekOcjena($misljenja) {
    $ocjene = array_column($misljenja, "ocjena");
    return number_format(array_sum($ocjene) / count($ocjene), 1, ',', '.');
}
