<?php
/**
 * Die zwei grossen Kontaktkacheln: Mobil (rot) und Werkstatt.
 *
 * Steht dort, wo frueher ein Formular stand — im Kontaktband am Fuss jeder
 * Seite, im Kontaktabschnitt der Startseite und oben auf der Kontaktseite.
 * Die zweite Kachel war bis November 2026 WhatsApp; jetzt steht dort die
 * Festnetznummer der Werkstatt, die vorher nur klein darunter stand.
 *
 * Seit Dezember 2026 steht auf der Kontaktseite darunter die E-Mail-Adresse —
 * als schmale Zeile, nicht als dritte grosse Kachel: Anrufen bleibt der
 * erste Weg, und die Adresse passt in der Kachelschrift nicht in eine Zeile.
 *
 * @var bool $mit_mail  E-Mail-Zeile unter den Kacheln (nur Kontaktseite).
 */
$s         = site();
$mobil     = anruf();
$werkstatt = festnetz();
$email     = !empty($mit_mail) ? (string) get($s, 'kontakt.email', '') : '';
?>
<div class="kontakt-kacheln">
  <a class="kontakt-kachel ist-anruf" href="<?= attr($mobil['ziel']) ?>">
    <span class="kachel-icon"><?= icon('telefon') ?></span>
    <span class="kachel-text">
      <span class="kachel-label">Mobil anrufen</span>
      <span class="kachel-wert"><?= h($mobil['anzeige']) ?></span>
      <span class="kachel-zusatz"><?= h(get($s, 'oeffnungszeiten.text')) ?> · Einschätzung kostenlos</span>
    </span>
    <span class="kachel-pfeil" aria-hidden="true">→</span>
  </a>
  <a class="kontakt-kachel ist-festnetz" href="<?= attr($werkstatt['ziel']) ?>">
    <span class="kachel-icon"><?= icon('werkstatt') ?></span>
    <span class="kachel-text">
      <span class="kachel-label">Werkstatt · Festnetz</span>
      <span class="kachel-wert"><?= h($werkstatt['anzeige']) ?></span>
      <span class="kachel-zusatz">Direkt in der Halle in Korntal</span>
    </span>
    <span class="kachel-pfeil" aria-hidden="true">→</span>
  </a>
  <?php if ($email !== ''): ?>
  <a class="kontakt-mail" href="mailto:<?= attr($email) ?>">
    <?= icon('mail') ?>
    <span class="kontakt-mail-label">E-Mail</span>
    <span class="kontakt-mail-adresse"><?= h($email) ?></span>
  </a>
  <?php endif; ?>
</div>
