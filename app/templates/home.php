<?php
/**
 * Startseite — 1:1 nach dem Design-Mockup (project/Reutter Website.dc.html).
 * Reihenfolge und Texte der Sektionen sind bewusst unveraendert.
 *
 * @var array<string,mixed> $seite  Inhalt aus data/content/home.json
 */
$s          = site();
/* Nur was sich am Fahrzeug verorten laesst. Transport und Abschleppen sind
   Logistik und haben deshalb keinen hotspot — ohne diesen Filter griffe die
   Schleife unten auf $l['hotspot']['x'] zu und die Startseite waere kaputt. */
$leistungen = array_values(array_filter(
    content('leistungen')['eintraege'],
    static fn (array $l): bool => isset($l['hotspot'])
));
$kennzahl   = static fn (string $k): string => (string) get(site(), "kennzahlen.$k.wert", '');

/* Die Jahre im Handwerk werden aus dem Gruendungsjahr gerechnet, nicht
   eingetragen. Eine feste Zahl waere in zwoelf Monaten falsch, und niemand
   denkt daran, sie nachzupflegen — genau so ist die erfundene 25 entstanden. */
$jahre      = static function (): string {
    $start = (int) get(site(), 'kennzahlen.gruendungsjahr.wert', 0);

    return $start > 0 ? (string) max(0, (int) date('Y') - $start) : '';
};

/* Der Betrieb steht nur hier — die Unterseiten verweisen ueber @id darauf,
   statt ihn zu wiederholen. */
$jsonld = [seo_jsonld_betrieb()];

partial('kopf', [
    'titel'        => get($seite, 'seo.titel'),
    'beschreibung' => get($seite, 'seo.beschreibung'),
    'aktiv'        => '',
    'jsonld'       => $jsonld,
    'og_bild'      => get($seite, 'hero.bild'),
    'og_bild_alt'  => get($seite, 'hero.bild_alt'),
    'lcp_bild'     => get($seite, 'hero.bild'),
    'lcp_sizes'    => '(max-width: 980px) 100vw, 50vw',
]);
?>

<!-- Hero -->
<section id="top" class="hero">
  <div class="parallax-frame">
    <div class="parallax-layer">
      <?= bild(get($seite, 'hero.bild'), get($seite, 'hero.bild_alt'), [
          'class' => 'slot-img',
          'sizes' => '(max-width: 980px) 100vw, 50vw',
          // Das Bild ueber der Falz — es soll nicht warten.
          'fetchpriority' => 'high',
      ]) ?>
    </div>
  </div>
  <div class="scrim" aria-hidden="true"></div>
  <div class="accent-bar" aria-hidden="true"></div>
  <div class="wrap">
    <div class="hero-copy">
      <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'hero.kicker')) ?></span></div>
      <?php /* Die graue zweite Zeile ist frei: „Alles aus einer Hand." ist im
              November 2026 entfallen. Bleibt das Feld leer, steht nur die
              erste Zeile da — ohne leeren Umbruch darunter. */ ?>
      <?php $zusatz = (string) get($seite, 'hero.titel_zusatz', ''); ?>
      <h1><?= h(get($seite, 'hero.titel')) ?><?php if ($zusatz !== ''): ?><br><span class="muted"><?= h($zusatz) ?></span><?php endif; ?></h1>
      <p class="lead"><?= h(get($seite, 'hero.lead')) ?></p>
      <div class="cta-row">
        <?php partial('anruf-knoepfe'); ?>
      </div>
      <p class="fineprint"><?= h(get($seite, 'hero.fineprint')) ?></p>
    </div>
    <?php /* Seit Dezember 2026 ohne Kasten: die Jahre im Handwerk als grosse
            Konturzahl, das Bewertungssiegel schraeg daneben. Die zweite
            Kachel „7 Leistungen, ein Ansprechpartner" ist entfallen — sie
            sagte zu wenig (Francesco). */ ?>
    <div class="hero-stats ist-plakette">
      <?php partial('bewertungs-siegel', ['klasse' => 'ist-hero']); ?>
      <?php if ($jahre() !== ''): ?>
      <div class="stat stat-jahre">
        <div class="value"><?= h($jahre()) ?></div>
        <div class="label"><?= swash() ?><span>Jahre im Handwerk</span></div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php partial('trust-strip', ['punkte' => $seite['trust']]); ?>

<?php /* Hagelschaden — seit Dezember 2026 auf Daniels Wunsch hervorgehoben.
        Gleicher Aufbau wie der Transport-Abschnitt weiter unten. Ohne
        Ueberschrift im Panel entfaellt der ganze Abschnitt. */ ?>
<?php if ((string) get($seite, 'hagel.titel', '') !== ''): ?>
<!-- Hagelschaden -->
<?php $hagelBild = (string) get($seite, 'hagel.bild', ''); ?>
<section class="section-white hagel-abschnitt<?= $hagelBild === '' ? ' ohne-bild' : '' ?>">
  <div class="wrap">
    <div class="grenzen-grid">
      <div class="grenzen-intro">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'hagel.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'hagel.titel')) ?></h2>
        <p><?= h(get($seite, 'hagel.lead')) ?></p>
        <a class="karte-link" href="/leistungen/dellen-hagelschaden/">
          <?= h(get($seite, 'hagel.link_text')) ?> <span aria-hidden="true">→</span>
        </a>
      </div>
      <div class="grenzen-punkte">
        <?php foreach (get($seite, 'hagel.punkte', []) as $p): ?>
        <div class="grenzen-punkt">
          <h3><?= h($p['titel']) ?></h3>
          <p><?= h($p['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php if ($hagelBild !== ''): ?>
    <figure class="transport-bild">
      <?= bild(get($seite, 'hagel.bild'), get($seite, 'hagel.bild_alt', ''), [
          'class' => 'slot-img',
          'sizes' => '(max-width: 1440px) 92vw, 1312px',
      ]) ?>
    </figure>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<!-- Leistungen / Hotspot -->
<section id="leistungen" class="section section-light">
  <div class="wrap">
    <div class="section-head light">
      <div style="max-width:720px">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'leistungen_sektion.kicker')) ?></span></div>
        <h2 class="rv"><?= h(get($seite, 'leistungen_sektion.titel')) ?></h2>
      </div>
      <p class="desc"><?= h(get($seite, 'leistungen_sektion.beschreibung')) ?></p>
    </div>

    <?php /* Die Kennung fasst Marker, Chipleiste und Tafeln zusammen — der
            gemeinsame Umschalter in main.js sucht darin. */ ?>
    <div class="hotspot-panel" id="hotspot">
      <div class="hotspot-visual">
        <?= bild(get($seite, 'leistungen_sektion.bild'), get($seite, 'leistungen_sektion.bild_alt'), [
            'class' => 'slot-img',
            'sizes' => '(max-width: 980px) 92vw, 52vw',
        ]) ?>
        <div class="scrim" aria-hidden="true"></div>
        <div class="tag">Interaktiv · <?= count($leistungen) ?> Bereiche</div>
        <?php /* Die Marker stehen in Prozent des Fotos, nicht des Rahmens.
                Der Rahmen hat je nach Bildschirm ein anderes Seitenverhaeltnis
                und schneidet das Foto anders zu; die Ebene der Marker wird
                deshalb im CSS genauso gross gerechnet wie das zugeschnittene
                Foto. Dafuer braucht sie dessen Seitenverhaeltnis. */ ?>
        <?php $hq = bild_quellen((string) get($seite, 'leistungen_sektion.bild')); ?>
        <div id="hotspot-dots" class="hotspot-dots"<?= $hq['hoehe'] > 0 ? ' style="--bild-ar:' . round($hq['breite'] / $hq['hoehe'], 4) . '"' : '' ?>>
          <?php foreach ($leistungen as $i => $l): ?>
          <button type="button" class="hotspot-dot<?= $i === 0 ? ' active' : '' ?>"
                  style="left:<?= (float) $l['hotspot']['x'] ?>%;top:<?= (float) $l['hotspot']['y'] ?>%"
                  data-spot="<?= $i ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                  aria-controls="hs-panel-<?= $i ?>">
            <span class="bubble"><span class="ring" aria-hidden="true"></span><?= h($l['num']) ?></span>
            <span class="visually-hidden"><?= h($l['titel']) ?></span>
          </button>
          <?php endforeach; ?>
        </div>
      </div>

      <?php /* Zweite Bedienung fuers Handy: die Marker im Bild sind 34 px
              gross und stehen teils dicht beieinander — mit dem Daumen ist das
              nichts. Die Leiste ist nur unterhalb 640 px sichtbar.

              Sie startet mit hidden und wird von main.js freigeschaltet: ohne
              JavaScript wuerden hier sieben Knoepfe stehen, die nichts tun,
              waehrend darunter ohnehin alle Bereiche untereinander lesbar
              sind. */ ?>
      <div class="hotspot-chips" id="hotspot-chips" role="group"
           aria-label="Bereich wählen" hidden>
        <?php foreach ($leistungen as $i => $l): ?>
        <button type="button" class="hotspot-chip" data-spot="<?= $i ?>"
                aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"
                aria-controls="hs-panel-<?= $i ?>">
          <span class="nummer"><?= h($l['num']) ?></span><?= h($l['titel']) ?>
        </button>
        <?php endforeach; ?>
      </div>

      <?php /* Alle sieben Panels stehen im HTML — der Text ist damit fuer
              Suchmaschinen sichtbar, JS blendet nur um. */ ?>
      <div class="hotspot-detail">
        <?php foreach ($leistungen as $i => $l): ?>
        <div class="hs-panel<?= $i === 0 ? ' is-active' : '' ?>" id="hs-panel-<?= $i ?>">
          <div class="head">
            <span class="tag"><?= h($l['tag']) ?></span>
            <span class="count"><?= h($l['num']) ?> / <?= h(str_pad((string) count($leistungen), 2, '0', STR_PAD_LEFT)) ?></span>
          </div>
          <h3><?= h($l['titel']) ?></h3>
          <p class="lead"><?= h($l['lead']) ?></p>
          <ul class="bullets">
            <?php foreach ($l['bullets'] as $b): ?>
            <li><?= swash() ?><span><?= h($b) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <div class="cta">
            <?php partial('anruf-knoepfe', ['groesse' => 'kompakt']); ?>
            <?php if ($l['eigene_seite']): ?>
            <a class="hint-link" href="/leistungen/<?= attr($l['slug']) ?>/">Mehr zu <?= h($l['titel']) ?> →</a>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php /* Transport und Abschleppen stehen hinter dem Hotspot-Panel und nicht
        darin: sie gehoeren nicht zur Aufbereitung und lassen sich nicht auf
        dem Fahrzeugfoto verorten. Aufbau wie die Grenzen-Bloecke der
        Leistungsseiten — links die Einordnung, rechts die Punkte. */ ?>
<!-- Transport & Abschleppdienst -->
<section class="section-white">
  <div class="wrap">
    <div class="grenzen-grid">
      <div class="grenzen-intro">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'transport.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'transport.titel')) ?></h2>
        <p><?= h(get($seite, 'transport.lead')) ?></p>
        <a class="karte-link" href="/leistungen/transport-abschleppdienst/">
          <?= h(get($seite, 'transport.link_text')) ?> <span aria-hidden="true">→</span>
        </a>
      </div>
      <div class="grenzen-punkte">
        <?php foreach (get($seite, 'transport.punkte', []) as $p): ?>
        <div class="grenzen-punkt">
          <h3><?= h($p['titel']) ?></h3>
          <p><?= h($p['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php /* Seit November 2026 ein breites Foto unter dem Text: der eigene
            Transporter mit Fahrzeug auf dem Anhaenger. Ohne Foto im Panel
            entfaellt es einfach. */ ?>
    <?php if ((string) get($seite, 'transport.bild', '') !== ''): ?>
    <figure class="transport-bild">
      <?= bild(get($seite, 'transport.bild'), get($seite, 'transport.bild_alt', ''), [
          'class' => 'slot-img',
          'sizes' => '(max-width: 1440px) 92vw, 1312px',
      ]) ?>
    </figure>
    <?php endif; ?>
  </div>
</section>

<!-- Vorher / Nachher -->
<?php /* Nur Faelle mit zwei verschiedenen Fotos, siehe vergleich_echt().
        Bleibt keiner uebrig, entfaellt der Abschnitt ganz. */ ?>
<?php $faelle = array_values(array_filter(get($seite, 'ergebnisse.faelle', []), 'vergleich_echt')); ?>
<?php if ($faelle !== []): ?>
<section id="ergebnisse" class="section section-dark ba-section">
  <div class="top-rule" aria-hidden="true"></div>
  <div class="wrap">
    <div class="ba-head">
      <div>
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'ergebnisse.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'ergebnisse.titel')) ?></h2>
      </div>
      <div class="case-list" id="case-list">
        <?php foreach ($faelle as $i => $f): ?>
        <?php /* Auch die srcset-Listen mitgeben: seit die Bilder in mehreren
                Groessen ausgeliefert werden, genuegt ein Tausch von src nicht
                mehr — der Browser bleibt sonst bei der Fassung aus srcset. */ ?>
        <?php $qv = bild_quellen($f['vorher']); $qn = bild_quellen($f['nachher']); ?>
        <button type="button" class="case-btn<?= $i === 0 ? ' active' : '' ?>" data-case="<?= $i ?>"
                data-vorher="<?= attr(upload($f['vorher'])) ?>" data-nachher="<?= attr(upload($f['nachher'])) ?>"
                data-vorher-srcset="<?= attr($qv['srcset']) ?>" data-nachher-srcset="<?= attr($qn['srcset']) ?>"
                data-name="<?= attr($f['name']) ?>" data-note="<?= attr($f['note']) ?>"
                aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>">
          <?= h($f['name']) ?><span class="meta"><?= h($f['meta']) ?></span>
        </button>
        <?php endforeach; ?>
      </div>
    </div>

    <?php $erst = $faelle[0]; ?>
    <?php /* Die Beschriftung steht neben dem Regler, nicht darin: Auf dem
            Desktop liegt sie trotzdem unten rechts auf dem Bild, auf dem Handy
            darunter — dort verdeckte sie sonst ein Drittel des Fotos, und
            genau da sitzt oft die Delle. */ ?>
    <div class="ba-buehne">
    <div class="ba-frame" id="ba-frame" data-start="<?= attr((string) get($seite, 'ergebnisse.start_position', 52)) ?>">
      <div class="layer layer-before">
        <?= bild($erst['vorher'], 'Vorher — Zustand vor der Bearbeitung', [
            'class' => 'slot-img', 'id' => 'ba-img-before',
            'sizes' => '(max-width: 980px) 92vw, min(92vw, 1312px)',
        ]) ?>
      </div>
      <div class="layer layer-after" id="ba-after">
        <?= bild($erst['nachher'], 'Nachher — Zustand nach der Bearbeitung', [
            'class' => 'slot-img', 'id' => 'ba-img-after',
            'sizes' => '(max-width: 980px) 92vw, min(92vw, 1312px)',
        ]) ?>
      </div>
      <div class="ba-handle" id="ba-handle" aria-hidden="true">
        <div class="grip"><span>←</span><span>→</span></div>
      </div>
      <div class="ba-label before">Vorher</div>
      <div class="ba-label after">Nachher</div>
    </div>
    <div class="ba-caption">
      <div class="name" id="ba-case-name"><?= h($erst['name']) ?></div>
      <div class="note" id="ba-case-note"><?= h($erst['note']) ?></div>
    </div>
    </div>
    <p class="ba-hint"><?= h(get($seite, 'ergebnisse.hinweis')) ?></p>
  </div>
</section>
<?php endif; ?>

<!-- Ablauf -->
<section id="ablauf" class="section-white">
  <div class="wrap">
    <div class="ablauf-grid">
      <div class="ablauf-intro">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'ablauf.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'ablauf.titel')) ?></h2>
        <p><?= h(get($seite, 'ablauf.lead')) ?></p>
        <div class="cta-row">
          <?php partial('anruf-knoepfe', ['groesse' => 'kompakt', 'anruf_klasse' => 'btn-dark', 'zweit_klasse' => 'btn-linie']); ?>
        </div>
      </div>
      <div class="step-list">
        <?php $schritte = get($seite, 'ablauf.schritte', []); ?>
        <?php foreach ($schritte as $i => $sch): ?>
        <div class="step-row rv<?= $i === count($schritte) - 1 ? ' final' : '' ?>">
          <div class="num"><?= h($sch['num']) ?></div>
          <div>
            <h3><?= h($sch['titel']) ?></h3>
            <p><?= h($sch['text']) ?></p>
          </div>
          <?php /* Zeilenumbruch ist Teil des Layouts, deshalb bewusst als Markup.
                  Das Leerzeichen davor traegt die Zeile, wenn das Stylesheet
                  den Umbruch unter 1200 px ausblendet — dort steht die Dauer
                  unter dem Text und hat Platz fuer eine Zeile. */ ?>
          <div class="duration"><?= preg_replace('~\s*<br\s*/?>\s*~i', ' <br>', strip_tags($sch['dauer'], '<br>')) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Galerie -->
<section id="galerie" class="section section-dark">
  <div class="wrap">
    <div class="gallery-head">
      <div>
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'galerie.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'galerie.titel')) ?></h2>
      </div>
      <a href="/galerie/" class="link"><?= h(get($seite, 'galerie.link_text')) ?></a>
    </div>
    <div class="gallery-grid">
      <?php foreach (get($seite, 'galerie.kacheln', []) as $k): ?>
      <?php
        $klassen = 'tile';
        if (($k['span'] ?? 1) === 2) { $klassen .= ' span-2'; }
        if (($k['row']  ?? 1) === 2) { $klassen .= ' row-2'; }
      ?>
      <div class="<?= attr($klassen) ?>">
        <?= bild($k['bild'], $k['alt'], [
            'class' => 'slot-img',
            'sizes' => '(max-width: 640px) 92vw, (max-width: 980px) 46vw, 23vw',
        ]) ?>
        <?php if (isset($k['caption'])): ?><div class="caption"><?= h($k['caption']) ?></div><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php partial('mobil-banner', ['b' => $seite['mobiler_service']]); ?>

<!-- Betrieb & Bewertungen -->
<section id="betrieb" class="section section-light">
  <div class="wrap">
    <div class="betrieb-top">
      <div class="betrieb-photo">
        <?= bild(get($seite, 'betrieb.bild'), get($seite, 'betrieb.bild_alt'), [
            'class' => 'slot-img',
            'sizes' => '(max-width: 980px) 92vw, 45vw',
        ]) ?>
        <div class="badge">
          <div class="name"><?= h(get($seite, 'betrieb.badge.name')) ?></div>
          <div class="desc"><?= h(get($seite, 'betrieb.badge.text')) ?></div>
        </div>
      </div>
      <div class="betrieb-copy">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'betrieb.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'betrieb.titel_vorne')) ?><?= h($jahre()) ?><?= h(get($seite, 'betrieb.titel_hinten')) ?></h2>
        <?php foreach (get($seite, 'betrieb.absaetze', []) as $absatz): ?>
        <p><?= h($absatz) ?></p>
        <?php endforeach; ?>
        <div class="betrieb-stats">
          <div class="stat">
            <div class="value"><?= h($jahre()) ?></div>
            <div class="label">Jahre Erfahrung</div>
          </div>
          <div class="stat">
            <div class="value"><?= h($kennzahl('google_bewertung')) ?></div>
            <div class="label">Google-Schnitt</div>
          </div>
          <div class="stat">
            <div class="value"><?= h(get($seite, 'betrieb.kachel_3.wert')) ?></div>
            <div class="label"><?= h(get($seite, 'betrieb.kachel_3.label')) ?></div>
          </div>
        </div>
      </div>
    </div>

    <?php /* Bewertungen sind Stammdaten — der geteilte Fuss zeigt sie auf allen
            anderen Seiten. Hier stehen sie im Abschnitt „Betrieb", der seine h2
            schon hat, deshalb eine Ebene tiefer; und deshalb ist der Block im
            Fuss auf dieser Seite unterdrueckt. */ ?>
    <?php partial('bewertungen', ['ebene' => 'h3']); ?>
  </div>
</section>

<!-- Kontakt -->
<?php /* Bis Oktober 2026 stand hier das dreistufige Anfrageformular. Der
        Inhaber will angerufen werden — deshalb jetzt die zwei Kacheln (Mobil
        und Werkstatt) und daneben, wo die Werkstatt liegt. Das Formular gibt
        es nur noch ganz unten auf der Kontaktseite. Die Sprungmarke #anfrage
        bleibt, damit alte Verweise ankommen. */ ?>
<section id="anfrage" class="section anfrage-section">
  <div class="deco" aria-hidden="true"></div>
  <div class="wrap">
    <div class="anfrage-grid ist-kontakt">
      <div class="anfrage-intro">
        <div class="kicker"><?= swash() ?><span class="label"><?= h(get($seite, 'anfrage.kicker')) ?></span></div>
        <h2><?= h(get($seite, 'anfrage.titel')) ?></h2>
        <p><?= h(get($seite, 'anfrage.lead')) ?></p>
        <?php partial('kontakt-kacheln'); ?>
      </div>

      <div class="anfrage-ort">
        <?php /* Dasselbe Kartenbild wie auf der Kontaktseite — es wird dort im
                Panel gepflegt, nicht zweimal. */ ?>
        <?php $karte = (array) get(content('kontakt'), 'anfahrt.karte', []); ?>
        <div class="map-frame">
          <?php if (trim((string) ($karte['bild'] ?? '')) !== ''): ?>
            <a class="map-link" href="/kontakt/#anfahrt" aria-label="Anfahrt auf der Kontaktseite">
              <?= bild((string) $karte['bild'], (string) ($karte['bild_alt'] ?? ''), [
                  'class' => 'slot-img',
                  'sizes' => '(max-width: 980px) 92vw, 45vw',
              ]) ?>
            </a>
            <?php partial('karten-quelle', ['karte' => $karte]); ?>
          <?php else: ?>
            <div class="img-placeholder"><span><?= h(get($seite, 'anfrage.karte_platzhalter')) ?></span></div>
          <?php endif; ?>
        </div>
        <div class="ort-zeile">
          <?= swash() ?>
          <div>
            <address>
              <strong><?= h(get($s, 'firma.name')) ?></strong><br>
              <?= h(get($s, 'firma.strasse')) ?>, <?= h(get($s, 'firma.plz')) ?> <?= h(get($s, 'firma.ort')) ?>
            </address>
            <?php if (($vorlauf = (string) get($s, 'oeffnungszeiten.hinweis', '')) !== ''): ?>
            <p><?= h($vorlauf) ?></p>
            <?php endif; ?>
          </div>
          <a class="ort-link" href="/kontakt/#anfahrt">Anfahrt <span aria-hidden="true">→</span></a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php /* Beide Bloecke aus: Bewertungen stehen oben im Abschnitt "Betrieb", und
        beide Nummern stehen direkt darueber im Kontaktabschnitt. */ ?>
<?php partial('fuss', ['zeigeBewertungen' => false, 'zeigeFormular' => false]); ?>
