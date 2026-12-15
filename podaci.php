<?php
// podaci.php — svi podaci stranice na jednom mjestu (mijenjaš ovdje, ne u HTML-u)

// ===== Usluge =====
$usluge = [
 ["ikona" => "⌁", "naslov" => "Penetration Testing",
  "opis" => "Kontrolirano testiranje sustava kojim pokušavamo pronaći ranjivosti prije nego što ih pronađe netko s lošim namjerama.",
  "stavke" => ["Web aplikacije", "API sustavi", "Vanjska infrastruktura", "Interna mreža", "Prioritizirani izvještaj"]],
 ["ikona" => "◈", "naslov" => "Security Assessment",
  "opis" => "Sveobuhvatna procjena razine sigurnosti organizacije i identifikacija područja koja zahtijevaju poboljšanje.",
  "stavke" => ["Procjena infrastrukture", "Analiza procesa", "Risk assessment", "Security roadmap", "Management izvještaj"]],
 ["ikona" => "◉", "naslov" => "Cloud Security",
  "opis" => "Pregled sigurnosne konfiguracije cloud infrastrukture i identiteta kako bi se smanjio rizik pogrešnih postavki.",
  "stavke" => ["Cloud konfiguracija", "Identity & Access", "Storage sigurnost", "Logging", "Security baseline"]],
 ["ikona" => "◎", "naslov" => "Identity Security",
  "opis" => "Zaštita korisničkih računa, privilegija i pristupa poslovnim sustavima.",
  "stavke" => ["MFA procjena", "Privileged accounts", "Access review", "Password policy", "Least privilege"]],
 ["ikona" => "◇", "naslov" => "Phishing Awareness",
  "opis" => "Edukacija zaposlenika i simulacije socijalnog inženjeringa usmjerene na podizanje svijesti.",
  "stavke" => ["Awareness edukacija", "Phishing simulacije", "Izvještaji", "Preporuke", "Follow-up trening"]],
 ["ikona" => "◌", "naslov" => "Incident Response",
  "opis" => "Podrška organizaciji u razumijevanju i koordinaciji aktivnosti nakon sigurnosnog incidenta.",
  "stavke" => ["Incident triage", "Analiza događaja", "Containment plan", "Lessons learned", "Preventivne mjere"]],
 ["ikona" => "▣", "naslov" => "Security Monitoring",
  "opis" => "Kontinuirano praćenje sigurnosnih događaja i definiranje postupaka za reagiranje na rizike.",
  "stavke" => ["Log monitoring", "Alerting", "Incident escalation", "Security reporting", "KPI dashboard"]],
 ["ikona" => "§", "naslov" => "Compliance & Governance",
  "opis" => "Pomoć u uspostavljanju sigurnosnih politika, kontrola i dokumentacije.",
  "stavke" => ["Security policies", "Risk register", "Kontrole", "Audit readiness", "Governance model"]],
 ["ikona" => "✦", "naslov" => "Security Training",
  "opis" => "Praktične edukacije za zaposlenike, IT timove i management.",
  "stavke" => ["Cyber hygiene", "Secure development", "Incident awareness", "Management briefing", "Custom workshops"]],
];

// ===== Cjenik održavanja =====
const CIJENA_PO_RACUNALU = 12;  // € po računalu mjesečno
const POPUST_POSTOTAK = 10;     // % popusta
const POPUST_OD_RACUNALA = 20;  // popust od 20 računala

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
