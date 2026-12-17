<?php
declare(strict_types=1);

/**
 * Inhalte kommen aus JSON-Dateien in data/content/ — keine Datenbank.
 * Das CMS schreibt genau diese Dateien, das Frontend liest sie.
 */

/**
 * Laedt eine Inhaltsdatei und haelt sie fuer die Dauer des Requests im Speicher.
 *
 * @return array<string,mixed>
 */
function content(string $name): array
{
    static $cache = [];

    if (isset($cache[$name])) {
        return $cache[$name];
    }

    // Nur Dateinamen aus Buchstaben, Ziffern, Bindestrich — kein Weg nach oben.
    if (!preg_match('/^[a-z0-9-]+$/', $name)) {
        throw new InvalidArgumentException("Ungueltiger Inhaltsname: {$name}");
    }

    $file = DATA_ROOT . '/content/' . $name . '.json';
    if (!is_file($file)) {
        throw new RuntimeException("Inhaltsdatei fehlt: {$name}.json");
    }

    $data = json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);

    return $cache[$name] = $data;
}

/**
 * Globale Stammdaten (Firma, Kontakt, Navigation).
 *
 * @return array<string,mixed>
 */
function site(): array
{
    return content('site');
}

/**
 * Das Urlaubsfenster beim Aufruf der Seite — aber nur im eingetragenen
 * Zeitraum. So erscheint und verschwindet er von selbst, ohne dass jemand
 * am Stichtag etwas umstellen muss.
 *
 * Gerechnet wird ausdruecklich in deutscher Zeit: Die Zeitzone des Servers
 * ist nirgends festgelegt, und unter UTC kaeme „18 Uhr" eine Stunde zu spaet.
 * Fehlt eine Angabe oder ist
 * sie nicht im Format TT.MM.JJJJ HH:MM, bleibt der Hinweis aus — lieber
 * kein Hinweis als einer, der nie wieder verschwindet.
 *
 * $jetzt nur fuer Tests. Lokal laesst sich ein Zeitpunkt auch ueber die
 * Umgebungsvariable REUTTER_JETZT vorgeben (php -S, gleiches Format).
 *
 * @return array{titel:string,text:string,kennung:string}|null
 */
function urlaub_hinweis(?DateTimeImmutable $jetzt = null): ?array
{
    $zone = new DateTimeZone('Europe/Berlin');
    $u    = (array) get(site(), 'urlaub', []);

    $lesen = static function (mixed $wert) use ($zone): ?DateTimeImmutable {
        $wert = trim((string) $wert);
        $zeit = DateTimeImmutable::createFromFormat('!d.m.Y H:i', $wert, $zone);
        // createFromFormat rechnet einen 31.02. still in den Maerz um — das
        // waere ein Tippfehler, kein Datum.
        return ($zeit !== false && $zeit->format('d.m.Y H:i') === $wert) ? $zeit : null;
    };

    $ab  = $lesen($u['ab'] ?? '');
    $bis = $lesen($u['bis'] ?? '');
    $titel = trim((string) ($u['titel'] ?? ''));
    if ($ab === null || $bis === null || $titel === '') {
        return null;
    }

    if ($jetzt === null) {
        $vorgabe = getenv('REUTTER_JETZT');
        $jetzt = (is_string($vorgabe) && $vorgabe !== '' ? $lesen($vorgabe) : null)
            ?? new DateTimeImmutable('now', $zone);
    }

    if ($jetzt < $ab || $jetzt >= $bis) {
        return null;
    }

    return [
        'titel'   => $titel,
        'text'    => trim((string) ($u['text'] ?? '')),
        // Wer das Fenster weggeklickt hat, sieht es in diesem Urlaub nicht
        // wieder; beim naechsten Zeitraum aendert sich die Kennung.
        'kennung' => $ab->format('YmdHi') . '-' . $bis->format('YmdHi'),
    ];
}

/**
 * Greift verschachtelt per Punktnotation zu und liefert einen Standardwert,
 * statt bei fehlenden Schluesseln eine Warnung zu werfen.
 *
 * Beispiel: get(site(), 'kontakt.telefon')
 */
function get(array $data, string $path, mixed $default = null): mixed
{
    foreach (explode('.', $path) as $key) {
        if (!is_array($data) || !array_key_exists($key, $data)) {
            return $default;
        }
        $data = $data[$key];
    }

    return $data;
}

/**
 * Die Leistungen, die laut Angebot eine eigene Unterseite bekommen.
 * 'Felgen & Reifen' ist bewusst nicht dabei und laeuft unter Exterieur mit.
 *
 * @return list<array<string,mixed>>
 */
function leistungen_mit_seite(): array
{
    return array_values(array_filter(
        content('leistungen')['eintraege'],
        static fn (array $l): bool => $l['eigene_seite'] === true
    ));
}

/**
 * Die Leistungen mit eigener Seite samt den Zusaetzen der Uebersichtsseite —
 * Nummer, Kurztext, Schlagworte, Vorschaubild — in deren Reihenfolge.
 *
 * Gebraucht von der Uebersicht /leistungen/ und vom Aufklappmenue im Kopf
 * jeder Seite, damit beide dieselbe Liste in derselben Ordnung zeigen.
 * Leistungen ohne Eintrag in leistungen-hub.json fallen raus, statt
 * halbfertig zu erscheinen.
 *
 * @return list<array<string,mixed>>
 */
function leistungen_mit_zusatz(): array
{
    $zusatz = content('leistungen-hub')['eintraege'] ?? [];
    $liste  = [];
    foreach (leistungen_mit_seite() as $l) {
        if (isset($zusatz[$l['slug']])) {
            $liste[] = $zusatz[$l['slug']] + $l;
        }
    }
    usort($liste, static fn (array $a, array $b): int => strcmp((string) $a['num'], (string) $b['num']));

    return $liste;
}
