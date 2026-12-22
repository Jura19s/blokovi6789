<?php
// logika.php — PHP logika (funkcije i izračuni); podaci su u podaci.php, HTML u index.php
require __DIR__ . "/podaci.php";
require_once __DIR__ . "/dijelovi/funkcije.php";
date_default_timezone_set('Europe/Zagreb');

// ===== Radno vrijeme =====
$dan = (int) date('N');   // 1 = ponedjeljak ... 7 = nedjelja
$sat = (int) date('G');   // 0-23

if (jeOtvoreno($dan, $sat)) {
    $poruka = "Otvoreno — radimo do " . ($dan == 6 ? "13:00" : "16:00"); $klasa = "otvoreno";
} else {
    $poruka = "Zatvoreno"; $klasa = "zatvoreno";
}

// ===== Cjenik održavanja =====
function redoviCjenika() {
    $html = "";
    for ($n = 5; $n <= 50; $n += 5) {
        $iznos = $n * CIJENA_PO_RACUNALU;
        $imaPopust = $n >= POPUST_OD_RACUNALA;
        if ($imaPopust) { $iznos = $iznos * (1 - POPUST_POSTOTAK / 100); }
        $html .= "<tr" . ($imaPopust ? ' class="popust"' : '') . "><td>$n</td><td>" . formatirajCijenu($iznos) . "</td></tr>\n";
    }
    return $html;
}

// ===== Izbornici u obrascu =====
function opcijeZaposlenika() {
    $html = "";
    for ($i = 10; $i <= 200; $i += 10) {
        $html .= "<option value=\"$i\">$i</option>\n";
    }
    return $html;
}

function opcijeGodina() {
    $html = "";
    for ($g = (int) date('Y'); $g >= 1990; $g--) {
        $html .= "<option value=\"$g\">$g</option>\n";
    }
    return $html;
}

// ===== Mišljenja klijenata =====
// Prosjek ocjena iz niza nizova (array_column izvuče samo stupac "ocjena"); jedna decimala, hrvatski zapis.
function prosjekOcjena($misljenja) {
    $ocjene = array_column($misljenja, "ocjena");
    return number_format(array_sum($ocjene) / count($ocjene), 1, ',', '.');
}
