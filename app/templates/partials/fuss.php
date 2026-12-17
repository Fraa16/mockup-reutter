<?php
/**
 * Seitenfuss. Traegt vier Bloecke, wie im zweiten Design-Bundle vorgegeben:
 * Bewertungen → Kontaktband → Fussbereich → Sticky-Leiste.
 *
 * @var bool   $zeigeBewertungen  Bewertungsblock. Auf der Startseite aus, weil
 *                                die Bewertungen dort schon im Abschnitt
 *                                "Betrieb" stehen — sonst stuenden sie zweimal.
 * @var bool   $zeigeFormular     Kontaktband mit beiden Nummern (bis
 *                                Oktober 2026 ein Kurzformular, daher der
 *                                Name). Aus auf Startseite und Kontaktseite,
 *                                die dieselben Kacheln schon weiter oben
 *                                zeigen, und auf /danke/.
 * @var bool   $zeigeLeiste       Sticky-Leiste. Auf /danke/ aus, weil die
 *                                Anfrage gerade heraus ist.
 * @var string $ctaUeberschrift   Ueberschrift ueber dem Kontaktband.
 */
$s = site();

$zeigeBewertungen = $zeigeBewertungen ?? true;
$zeigeFormular    = $zeigeFormular    ?? true;
$zeigeLeiste      = $zeigeLeiste      ?? true;
$ctaUeberschrift  = $ctaUeberschrift  ?? 'Sagen Sie uns, was ansteht.';
$anruf            = anruf();
$werkstatt        = festnetz();
$email            = (string) get($s, 'kontakt.email', '');

?>
</main>

<?php if ($zeigeBewertungen): ?>
<!-- Bewertungen -->
<section class="reviews-section">
  <div class="wrap">
    <?php partial('bewertungen', ['ebene' => 'h2']); ?>
  </div>
</section>
<?php endif; ?>

<?php if ($zeigeFormular): ?>
  <?php partial('kurzanfrage', ['ueberschrift' => $ctaUeberschrift]); ?>
<?php endif; ?>

<!-- Footer -->
<footer class="site-footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-brand">
        <?php /* Im Fuss ist Platz — hier steht das vollständige Logo mit den
                Karosserielinien, nicht nur die Buchstaben. */ ?>
        <img class="logo-bild ist-gross" src="<?= attr(asset('logo/reutter-weiss.svg')) ?>"
             alt="Smartrepair Reutter" width="1697" height="131" loading="lazy">
        <p><?= h(get($s, 'footer.beschreibung')) ?></p>
        <?php /* Von Oktober bis Dezember 2026 stand hier keine E-Mail-Adresse,
                weil der Betrieb angerufen werden will. Seit Dezember 2026 steht
                sie wieder da — nach den beiden Nummern, die zuerst kommen. */ ?>
        <div class="contact">
          <a href="<?= attr($anruf['ziel']) ?>">Mobil <?= h($anruf['anzeige']) ?></a>
          <a href="<?= attr($werkstatt['ziel']) ?>">Werkstatt <?= h($werkstatt['anzeige']) ?></a>
          <?php if ($email !== ''): ?>
          <a href="mailto:<?= attr($email) ?>">E-Mail <?= h($email) ?></a>
          <?php endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <div class="heading">Leistungen</div>
        <div class="links">
          <?php /* Nur die sechs Leistungen mit eigener Seite, wie im Entwurf.
                  'Felgen & Reifen' hat keine und bleibt ueber die Startseite und
                  den Exterieur-Abschnitt erreichbar. */ ?>
          <?php foreach (leistungen_mit_seite() as $l): ?>
            <a href="/leistungen/<?= attr($l['slug']) ?>/"><?= h($l['seitenname']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="footer-col">
        <div class="heading">Einsatzgebiet</div>
        <div class="links">
          <?php foreach (get($s, 'einsatzgebiet', []) as $ort): ?>
            <span><?= h($ort) ?></span>
          <?php endforeach; ?>
          <span class="muted"><?= h(get($s, 'einsatzgebiet_zusatz')) ?></span>
        </div>
      </div>
      <div class="footer-col">
        <div class="heading">Rechtliches</div>
        <div class="links">
          <?php foreach (get($s, 'footer.rechtliches', []) as $punkt): ?>
            <a href="<?= attr($punkt['ziel']) ?>"><?= h($punkt['label']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php
      /* Partner und Freunde — Daniels Wunsch vom Dezember 2026. Eigene Zeile
         unter den Spalten statt einer fuenften Spalte: Die Liste darf wachsen,
         ohne dass die Spalten darueber enger werden. Nur http(s)-Adressen,
         damit ein Tippfehler im Panel keinen kaputten Link erzeugt. */
      $partner = array_values(array_filter(
          (array) get($s, 'footer.partner.eintraege', []),
          static fn ($p): bool => is_array($p)
              && trim((string) ($p['name'] ?? '')) !== ''
              && preg_match('#^https?://#i', (string) ($p['adresse'] ?? '')) === 1
      ));
      /* Chatifa (Webentwicklung) steht immer an vorletzter Stelle — auch wenn
         im Panel umsortiert wird. Bis Dezember 2026 stand Chatifa ganz hinten;
         seit Fahrzeugpflege Faude mit Satz dazukam, steht Faude am Ende, weil
         Chatifa hinter dem zweizeiligen Eintrag verloren wirkte (Francesco). */
      $istChatifa = static fn (array $p): bool => (bool) preg_match('#^https?://(www\.)?chatifa\.de(/|$)#i', trim((string) $p['adresse']));
      $andere = array_values(array_filter($partner, static fn (array $p): bool => !$istChatifa($p)));
      $chatifa = array_values(array_filter($partner, $istChatifa));
      $partner = $andere === []
          ? $chatifa
          : array_merge(array_slice($andere, 0, -1), $chatifa, array_slice($andere, -1));
    ?>
    <?php if ($partner !== []): ?>
    <div class="footer-partner">
      <div class="heading"><?= h(get($s, 'footer.partner.titel', 'Partner und Freunde')) ?></div>
      <div class="partner-links">
        <?php foreach ($partner as $p): ?>
          <?php $satz = trim((string) ($p['satz'] ?? '')); ?>
          <a href="<?= attr(trim((string) $p['adresse'])) ?>" target="_blank" rel="noopener"><?= h(trim((string) $p['name'])) ?><?php if ($satz !== ''): ?> <span class="partner-satz"><?= h($satz) ?></span><?php endif; ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= h(get($s, 'firma.name')) ?> · Alle Rechte vorbehalten</span>
      <span><?= h(get($s, 'oeffnungszeiten.text')) ?></span>
    </div>
    <?php /* Solange die Sticky-Leiste sichtbar ist, verdeckt sie sonst die
            letzte Fusszeile. main.js setzt dafuer eine Klasse am body. */ ?>
    <div class="footer-sticky-platz" aria-hidden="true"></div>
  </div>
</footer>

<?php if ($zeigeLeiste): ?>
<?php /* Anrufleiste — nur auf schmalen Bildschirmen sichtbar, siehe CSS
        und main.js. Serverseitig laesst sich das nicht entscheiden, deshalb
        steht das Markup immer da und wird ab 981 px ausgeblendet. Auf dem
        Handy ist sie der kuerzeste Weg zum Anruf: ein Daumentipp. */ ?>
<div class="sticky-bar" id="sticky-bar" data-ab-scroll="<?= attr((string) get($s, 'sticky_bar.ab_scroll', 600)) ?>">
  <div class="wrap">
    <div class="info">
      <?= swash() ?>
      <span class="headline"><?= h(get($s, 'sticky_bar.headline')) ?></span>
      <span class="subline"><?= h(get($s, 'sticky_bar.subline')) ?></span>
    </div>
    <div class="actions">
      <a href="<?= attr($werkstatt['ziel']) ?>" class="btn btn-outline btn-festnetz"><?= icon('werkstatt') ?><span>Werkstatt</span></a>
      <a href="<?= attr($anruf['ziel']) ?>" class="btn btn-red btn-anruf"><?= icon('telefon') ?><span>Mobil</span></a>
    </div>
  </div>
</div>
<?php endif; ?>

<script src="<?= attr(asset('js/main.js')) ?>" defer></script>
</body>
</html>
