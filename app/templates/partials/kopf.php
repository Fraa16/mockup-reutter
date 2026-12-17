<?php
/**
 * Seitenkopf: <head>, Utility-Bar und Header. Wird von jedem Seitentemplate
 * als erstes eingebunden.
 *
 * @var string      $titel        Seitentitel fuer <title> und og:title
 * @var string      $beschreibung Meta-Description
 * @var string      $aktiv        Schluessel des aktiven Menuepunkts:
 *                                leistungen | galerie | betrieb | kontakt
 * @var string|null $lcp_bild     Bild ueber der Falz, wird vorgeladen
 * @var string|null $lcp_sizes    dessen sizes-Angabe, muss zum <img> passen
 * @var string|null $og_bild      Vorschaubild beim Teilen; ohne Angabe das
 *                                Hero-Bild der Startseite
 * @var string|null $og_bild_alt  dessen Beschreibung
 * @var list<array>|null $jsonld  strukturierte Daten fuer diese Seite
 */
$s = site();
$titel        = $titel        ?? get($s, 'firma.name');
$beschreibung = $beschreibung ?? '';
$aktiv        = $aktiv        ?? '';
$lcp_bild     = $lcp_bild     ?? null;
$lcp_sizes    = $lcp_sizes    ?? null;
$anruf        = anruf();
$werkstatt    = festnetz();
?>
<!DOCTYPE html>
<html lang="de">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($titel) ?></title>
<meta name="description" content="<?= attr($beschreibung) ?>">

<?php /* Die zwei Schnitte, die ueber der Falz gebraucht werden. Der Rest laedt
        nach — so blockiert nichts das erste Rendern.

        Bewusst ohne asset() und damit ohne ?v=: Der Browser bringt ein
        Vorladen nur dann mit der spaeteren Anfrage zusammen, wenn die Adresse
        buchstabengleich ist. styles.css fordert die Schriften in ihren
        @font-face-Regeln ohne Anhaengsel an — mit Cache-Buster im Vorladen
        passte keine der beiden Adressen zur anderen, und jede Schrift kam
        zweimal ueber die Leitung. Sichtbar war das nur in der Browserkonsole:
        „preloaded using link preload but not used within a few seconds".

        Ein Cache-Buster fehlt hier auch nicht: Schriftdateien tragen ihren
        Schnitt im Namen und aendern sich nicht. */ ?>
<link rel="preload" href="/assets/fonts/saira-800-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/barlow-400-latin.woff2" as="font" type="font/woff2" crossorigin>
<?php if ($lcp_bild !== null): ?>
<?php
  /* Das Vorladen muss dieselben Groessen kennen wie das <img> weiter unten.
     Sonst holt der Browser hier die grosse Fassung und im Seitenkoerper noch
     einmal die kleine — das Bild waere doppelt geladen. */
  $lcpQuellen = bild_quellen(ltrim($lcp_bild, '/'));
  $lcpSizes   = $lcp_sizes ?? '(max-width: 980px) 100vw, 50vw';
?>
<link rel="preload" href="<?= attr(upload($lcp_bild)) ?>" as="image" fetchpriority="high"
      <?php if ($lcpQuellen['srcset'] !== ''): ?>imagesrcset="<?= attr($lcpQuellen['srcset']) ?>" imagesizes="<?= attr($lcpSizes) ?>"<?php endif; ?>>
<?php endif; ?>
<link rel="stylesheet" href="<?= attr(asset('css/styles.css')) ?>">
<link rel="icon" href="<?= attr(asset('favicon.svg')) ?>" type="image/svg+xml">

<?php
  /* Die kanonische Adresse verhindert, dass dieselbe Seite unter mehreren
     Schreibweisen im Index landet. Der Pfad kommt aus dem Router, damit hier
     nicht geraten wird. */
  $kanonisch = absolut(seo_pfad());
  $ogBild    = seo_vorschaubild($og_bild ?? null);
  $keinIndex = ($kein_index ?? false) || !seo_indexierbar();
?>
<?php if (!($kein_index ?? false)): ?>
<link rel="canonical" href="<?= attr($kanonisch) ?>">
<?php endif; ?>
<?php if ($keinIndex): ?>
<?php /* Fehlerseite, Vorschau auf Vercel oder lokal — nichts davon gehoert in
        den Index. Sobald die echte Domain hierher zeigt, faellt die Zeile fuer
        die Vorschau von selbst weg. */ ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>

<meta property="og:type" content="website">
<meta property="og:locale" content="de_DE">
<meta property="og:site_name" content="<?= attr(get($s, 'firma.name')) ?>">
<meta property="og:title" content="<?= attr($titel) ?>">
<meta property="og:description" content="<?= attr($beschreibung) ?>">
<meta property="og:url" content="<?= attr($kanonisch) ?>">
<?php if ($ogBild !== ''): ?>
<meta property="og:image" content="<?= attr($ogBild) ?>">
<meta property="og:image:alt" content="<?= attr($og_bild_alt ?? get($s, 'firma.name')) ?>">
<meta name="twitter:card" content="summary_large_image">
<?php endif; ?>

<?= seo_jsonld_ausgeben(...($jsonld ?? [])) ?>
</head>
<body>

<a class="skip-link" href="#inhalt">Zum Inhalt springen</a>

<!-- Utility bar -->
<div class="utility-bar">
  <div class="wrap">
    <div class="left">
      <span class="areas"><?= swash() ?><?= h(implode(' · ', get($s, 'einsatzgebiet', []))) ?></span>
      <span class="sep">|</span>
      <span><?= h(get($s, 'utility_bar.zusatz')) ?></span>
    </div>
    <?php /* Beide Nummern: die Werkstatt zuerst, weil sie sonst im Kopf
            nirgends steht — der rote Knopf darunter ist die Mobilnummer. */ ?>
    <div class="right">
      <span class="hours"><?= h(get($s, 'oeffnungszeiten.text')) ?></span>
      <span class="sep">|</span>
      <a class="phone ist-festnetz" href="<?= attr($werkstatt['ziel']) ?>"><?= icon('werkstatt') ?><span class="phone-label">Werkstatt</span><?= h($werkstatt['anzeige']) ?></a>
      <a class="phone" href="<?= attr($anruf['ziel']) ?>"><?= icon('telefon') ?><span class="phone-label">Mobil</span><?= h($anruf['anzeige']) ?></a>
    </div>
  </div>
</div>

<!-- Header -->
<header class="site-header">
  <div class="wrap">
    <?php /* Bis zum zweiten Design-Bundle war die Wortmarke aus HTML nachgebaut,
            weil das Logo nur als Rastergrafik vorlag. Jetzt steht die echte
            Marke da — beschnitten auf die Buchstaben, weil die feinen
            Karosserielinien des Originals bei 26 px Höhe nur Platz kosten und
            als Halbpixel ohnehin verschwinden.

            Vorlage ist 527 × 56 px, dargestellt wird sie halb so groß. Damit
            ist sie als Vektor auf jeder Bildschirmdichte scharf und wiegt ein
            Fuenftel der Rasterfassung.
            Der Alternativtext bleibt leer: der Link daneben trägt bereits ein
            aria-label, sonst würde alles doppelt vorgelesen. */ ?>
    <a href="/" class="logo" aria-label="<?= attr(get($s, 'firma.name')) ?> — zur Startseite">
      <img class="logo-bild" src="<?= attr(asset('logo/reutter-weiss.svg')) ?>"
           alt="" width="1697" height="131" fetchpriority="high">
      <span class="divider"></span>
      <?php /* Zweizeilig gesetzt: der Umbruch faellt auf das Leerzeichen,
              damit der Zusatz im Panel als ein Wort gepflegt wird. */ ?>
      <span class="sub"><?= str_replace(' ', '<br>', h(get($s, 'firma.logo_zusatz', ''))) ?></span>
    </a>
    <button class="nav-toggle" id="nav-toggle" aria-label="Menü öffnen" aria-expanded="false" aria-controls="main-nav">
      <span></span><span></span><span></span>
    </button>
    <nav class="main-nav" id="main-nav" aria-label="Hauptnavigation">
      <?php foreach (get($s, 'navigation', []) as $punkt): ?>
        <?php $ist_aktiv = $punkt['schluessel'] === $aktiv; ?>
        <?php if ($punkt['schluessel'] === 'leistungen'): ?>
          <?php partial('mega-menue', ['punkt' => $punkt, 'ist_aktiv' => $ist_aktiv]); ?>
        <?php else: ?>
        <a href="<?= attr($punkt['ziel']) ?>" class="nav-link<?= $ist_aktiv ? ' is-active' : '' ?>"<?= $ist_aktiv ? ' aria-current="page"' : '' ?>><?= h($punkt['label']) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
      <?php /* Bis Oktober 2026 stand hier „Termin anfragen" und fuehrte zum
              Formular. Der Inhaber will aber angerufen werden — deshalb die
              Mobilnummer selbst als Knopf. Die Werkstattnummer steht am
              Schreibtisch in der Servicezeile darueber (fuer zwei volle
              Nummern ist der Kopf zu schmal), im Menuepanel auf dem Handy
              als zweiter voller Knopf. */ ?>
      <div class="nav-kontakt">
        <a href="<?= attr($werkstatt['ziel']) ?>" class="btn btn-outline btn-festnetz nav-festnetz"><?= icon('werkstatt') ?><span>Werkstatt <?= h($werkstatt['anzeige']) ?></span></a>
        <a href="<?= attr($anruf['ziel']) ?>" class="btn btn-red btn-anruf"><?= icon('telefon') ?><span><?= h($anruf['anzeige']) ?></span></a>
      </div>
    </nav>
  </div>
</header>

<?php /* Utility-Leiste und Kopf sind fixiert; dieser Abstandhalter haelt den
        Inhalt darunter. Hoehe steckt in --kopf-hoehe, damit die Sprungmarken
        denselben Wert benutzen koennen. */ ?>
<div class="kopf-abstand" aria-hidden="true"></div>

<?php /* Urlaubshinweis als Fenster: steht nur im Zeitraum aus den
        Stammdaten im HTML (urlaub_hinweis()) und ist danach von selbst weg.
        Geoeffnet wird es von main.js — einmal pro Urlaub und Browser, nicht
        auf jeder Unterseite neu. Ohne JavaScript bleibt es zu; die Seite
        selbst ist davon nicht betroffen. Schliessen geht auch ohne Skript
        ueber das Formular mit method="dialog". */ ?>
<?php if (($urlaub = urlaub_hinweis()) !== null): ?>
<?php /* „28. Dezember" bleibt beim Umbruch zusammen. */
      $datum_zusammen = static fn (string $t): string => preg_replace('/(\d{1,2}\.) (?=\p{Lu})/u', '$1&nbsp;', h($t)); ?>
<dialog class="urlaub-popup" id="urlaub-popup" aria-labelledby="urlaub-titel" data-kennung="<?= attr($urlaub['kennung']) ?>">
  <form method="dialog" class="urlaub-popup-inhalt">
    <button class="urlaub-schliessen" value="x" aria-label="Hinweis schließen"><?= icon('schliessen') ?></button>
    <span class="urlaub-icon"><?= icon('kalender') ?></span>
    <h2 id="urlaub-titel"><?= $datum_zusammen($urlaub['titel']) ?></h2>
    <?php if ($urlaub['text'] !== ''): ?><p><?= $datum_zusammen($urlaub['text']) ?></p><?php endif; ?>
    <button class="btn btn-red" value="ok" autofocus>Verstanden</button>
  </form>
</dialog>
<?php endif; ?>

<main id="inhalt">
