<?php
// TSD-4RT | TVOJI_INICIJALI | 20.12.2026
// dijelovi/funkcije.php — sve vlastite funkcije projekta na jednom mjestu.
// Uključuje se s require_once, da se datoteka ne učita dvaput (inače: Cannot redeclare ...).

// ===== Konstante =====
const PDV = 0.25;   // stopa PDV-a (25 %); konstanta je vidljiva i unutar funkcija

// ===== Cijene =====
// Prima cijenu bez PDV-a, VRAĆA cijenu s PDV-om.
function cijenaSPdv($cijena) {
    return $cijena * (1 + PDV);
}

// 1234.5 -> "1.234,50 €" (vraća tekst, ne ispisuje).
function formatirajCijenu($iznos) {
    return number_format($iznos, 2, ',', '.') . " €";
}

// ===== Mišljenja =====
// Vraća zvjezdice kao tekst: zvjezdice(3) -> "★★★☆☆".
function zvjezdice($ocjena, $najvise = 5) {
    $tekst = "";
    for ($i = 1; $i <= $najvise; $i++) {
        $tekst .= ($i <= $ocjena) ? "★" : "☆";
    }
    return $tekst;
}

// ===== Radno vrijeme =====
// $dan: 1 = ponedjeljak ... 7 = nedjelja, $sat: 0-23.
// pon–pet 8–16, sub 9–13, ned zatvoreno.
function jeOtvoreno($dan, $sat) {
    if ($dan >= 1 && $dan <= 5) {
        return $sat >= 8 && $sat < 16;
    }
    if ($dan == 6) {
        return $sat >= 9 && $sat < 13;
    }
    return false;
}

// ===== Pozdrav =====
function pozdravPremaSatu($sat) {
    if ($sat < 12) {
        return "Dobro jutro";
    }
    if ($sat < 18) {
        return "Dobar dan";
    }
    return "Dobra večer";
}

// ===== Tablica iz niza nizova =====
// Zaglavlje = ključevi prvog retka (array_keys), zatim jedan <tr> po elementu.
// Funkcija ne zna ništa o sadržaju: ni nazive stupaca, ni njihov broj, ni broj redaka.
function tablicaIzNiza($redci) {
    if (count($redci) == 0) {
        return "<p>Nema podataka.</p>";
    }
    $html = "<table>\n<thead><tr>";
    foreach (array_keys($redci[0]) as $kljuc) {
        $html .= "<th>" . htmlspecialchars($kljuc) . "</th>";
    }
    $html .= "</tr></thead>\n<tbody>\n";
    foreach ($redci as $redak) {
        $html .= "<tr>";
        foreach ($redak as $vrijednost) {
            $html .= "<td>" . htmlspecialchars($vrijednost) . "</td>";
        }
        $html .= "</tr>\n";
    }
    return $html . "</tbody>\n</table>\n";
}
