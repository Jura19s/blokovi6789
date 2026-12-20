<?php
// TSD-4RT | TVOJI_INICIJALI | 20.12.2026
// podaci/usluge.php — niz usluga na JEDNOM mjestu.
// Uključuju ga (require_once) stranica Usluge i stranica Kontakt, pa promjena ovdje vrijedi svugdje.
// cijena = cijena u € BEZ PDV-a (demo podaci)

$usluge = [
 ["ikona" => "⌁", "naziv" => "Penetration Testing", "cijena" => 2490,
  "opis" => "Kontrolirano testiranje sustava kojim pokušavamo pronaći ranjivosti prije nego što ih pronađe netko s lošim namjerama.",
  "stavke" => ["Web aplikacije", "API sustavi", "Vanjska infrastruktura", "Interna mreža", "Prioritizirani izvještaj"]],
 ["ikona" => "◈", "naziv" => "Security Assessment", "cijena" => 1490,
  "opis" => "Sveobuhvatna procjena razine sigurnosti organizacije i identifikacija područja koja zahtijevaju poboljšanje.",
  "stavke" => ["Procjena infrastrukture", "Analiza procesa", "Risk assessment", "Security roadmap", "Management izvještaj"]],
 ["ikona" => "◉", "naziv" => "Cloud Security", "cijena" => 990,
  "opis" => "Pregled sigurnosne konfiguracije cloud infrastrukture i identiteta kako bi se smanjio rizik pogrešnih postavki.",
  "stavke" => ["Cloud konfiguracija", "Identity & Access", "Storage sigurnost", "Logging", "Security baseline"]],
 ["ikona" => "◎", "naziv" => "Identity Security", "cijena" => 790,
  "opis" => "Zaštita korisničkih računa, privilegija i pristupa poslovnim sustavima.",
  "stavke" => ["MFA procjena", "Privileged accounts", "Access review", "Password policy", "Least privilege"]],
 ["ikona" => "◇", "naziv" => "Phishing Awareness", "cijena" => 450,
  "opis" => "Edukacija zaposlenika i simulacije socijalnog inženjeringa usmjerene na podizanje svijesti.",
  "stavke" => ["Awareness edukacija", "Phishing simulacije", "Izvještaji", "Preporuke", "Follow-up trening"]],
 ["ikona" => "◌", "naziv" => "Incident Response", "cijena" => 1200,
  "opis" => "Podrška organizaciji u razumijevanju i koordinaciji aktivnosti nakon sigurnosnog incidenta.",
  "stavke" => ["Incident triage", "Analiza događaja", "Containment plan", "Lessons learned", "Preventivne mjere"]],
 ["ikona" => "▣", "naziv" => "Security Monitoring", "cijena" => 600,
  "opis" => "Kontinuirano praćenje sigurnosnih događaja i definiranje postupaka za reagiranje na rizike.",
  "stavke" => ["Log monitoring", "Alerting", "Incident escalation", "Security reporting", "KPI dashboard"]],
 ["ikona" => "§", "naziv" => "Compliance & Governance", "cijena" => 1100,
  "opis" => "Pomoć u uspostavljanju sigurnosnih politika, kontrola i dokumentacije.",
  "stavke" => ["Security policies", "Risk register", "Kontrole", "Audit readiness", "Governance model"]],
 ["ikona" => "✦", "naziv" => "Security Training", "cijena" => 300,
  "opis" => "Praktične edukacije za zaposlenike, IT timove i management.",
  "stavke" => ["Cyber hygiene", "Secure development", "Incident awareness", "Management briefing", "Custom workshops"]],
];
