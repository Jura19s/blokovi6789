<?php
// podaci.php — svi podaci stranice na jednom mjestu (mijenjaš ovdje, ne u HTML-u)

// ===== Usluge =====
// Niz $usluge je u podaci/usluge.php (uključuju ga stranice Usluge i Kontakt).

// ===== Cjenik održavanja =====
const CIJENA_PO_RACUNALU = 12;  // € po računalu mjesečno
const POPUST_POSTOTAK = 10;     // % popusta
const POPUST_OD_RACUNALA = 20;  // popust od 20 računala

// ===== PDV =====
const PDV = 25;                 // % PDV-a (Hrvatska)

// ===== Radno vrijeme (prikaz u tablici) =====
$radnoVrijeme = [
 ["dan" => "Ponedjeljak – petak", "sati" => "08:00 – 16:00"],
 ["dan" => "Subota", "sati" => "09:00 – 13:00"],
 ["dan" => "Nedjelja", "sati" => "Zatvoreno"],
];

// ===== Mišljenja klijenata =====
$misljenja = [
 ["ime" => "Marko Horvat", "tvrtka" => "Horvat d.o.o.", "ocjena" => 5, "tekst" => "Penetration test je otkrio propuste za koje nismo ni znali. Izvješće je jasno i odmah primjenjivo."],
 ["ime" => "Ana Kovač", "tvrtka" => "Kovač & Partneri", "ocjena" => 4, "tekst" => "Edukacija zaposlenika o phishingu bila je praktična i razumljiva. Preporučujem."],
 ["ime" => "Ivan Babić", "tvrtka" => "Babić Logistika", "ocjena" => 3, "tekst" => "Dobra procjena sigurnosti, a odgovor na incident bio je brz. Za vrijeme isporuke ima prostora za poboljšanje."],
];
