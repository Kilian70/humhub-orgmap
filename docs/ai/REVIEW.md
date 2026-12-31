# GitHub-Browsertests für OrgMap 1.4.15

- Basis: GitHub-Lauf 51801273785, OrgMap-Commit `37d213a`. Das gespeicherte
  Formular zeigt beim zweiten Speichern den Yii-Fehler zur Bild-URL. Der Test
  verwendet für das lokale Testbild jetzt `127.0.0.1`, wenn der Testserver
  unter `localhost` geöffnet ist. Datenbankprüfungen für URL, Grösse und
  Position bleiben Bestandteil des Tests.
- Der Vollbildtest prüft die Browser-API zuerst unabhängig von der OrgMap-
  Schaltfläche. Wenn der Browser den nativen Wechsel ablehnt, protokolliert
  der Test den Grund und simuliert die Browser-API. Er prüft in beiden Fällen
  Ein- und Ausschalten über die OrgMap-Schaltfläche samt `aria-pressed`.
- Testanleitung: Im gemeinsamen MAMP-Testlabor den zentralen Runner mit
  `run --version 1.19 --module orgmap --suite acceptance` ausführen. Auf
  GitHub die korrigierte Revision mit dem Workflow `HumHub runtime tests`
  prüfen. Nur Testcode geändert.
- Ergebnis: HumHub 1.19.6 im MAMP-Testlabor mit Firefox, 4 Tests und
  52 Assertions bestanden beim ersten Fix. Lauf 51804254561 bestätigte
  die Korrektur des Speichertests, der native Vollbildwechsel lief in Chrome
  weiterhin in einen Timeout.
- Lauf 51807895093 zeigte unter HumHub 1.19.6 mit PHP 8.5, dass der
  Test auf die Fehlermeldung nach fünf Sekunden abbrach. Das Formular
  meldet eine ausbleibende Bildantwort nach acht Sekunden. Beide Tests für
  kaputte Bildlinks warten jetzt bis zu 15 Sekunden auf den Fehlerzustand.

# Review: Hintergrund-Bedienhilfe 1.4.8

Regelgrundlage: Kilian70/humhub-ai-dev, Commit
3bfc6461247834453b0e261f7bd8dacd9da69f72.
Basis: stabile OrgMap1.4.7, Commit170ba897ad02f80120fdee3e66152ae0fed507b4.
Quellen und Umfang: PROJEKT.md. Tatsächliche Ergebnisse: ../TESTING-1.4.8.md.

Laufzeitänderung nur in views/admin/form.php: sichtbare Warnung bei verborgenem
gewähltem Bild und bei abgeschnittenen Elementen, explizite Bildkorrektur und
klare Beschriftungen. Keine automatische Korrektur beim Öffnen, kein automatisches
Speichern und keine Änderung anderer Knoten. Texte über Yii::t/Html::encode;
Korrekturbutton type=button. Berechtigungen, CSRF, Uploads und Migrationen
unverändert. Version1.4.8 ist eine Metadatenänderung gegenüber der getesteten Hilfe.

Neue Acceptance-Suite und Testactor prüfen die Hilfe im echten Firefox.
Die63 vorhandenen Modultests prüfen u.a. Gäste/Mitglieder/Verwalter,
POST-Grenzen, Uploadvalidierung, Schema und private Space-Verweise.

Befundklasse: freiwillige Bedienverbesserung. Farbmodus und Positionierung
sind kein belegter Widerspruch zu einer Core-API; die Hinweise verhindern
Missverständnisse. Kein Vue-Umbau und kein vollständiger Versionsaudit.

Manuelle Abnahme:
1. Administrator: Bild wählen, Nur Farbe setzen. Warnung erscheint; erst der
   Korrekturbutton wählt Nur Bild, Speichern bleibt erforderlich.
2. Administrator: Mittelpunkt0/0 setzen. Warnung erscheint; Zentrieren behebt
   die abgeschnittene Position bei einem ausreichend kleinen Element.
3. Administrator: Hintergrund aktivieren. Hinweis unterscheidet Einzelhintergrund
   und gesamte Karte; andere Elemente bleiben beim Bearbeiten erhalten.

1.18 wurde für diese Änderung auf Nutzerwunsch nicht erneut geprüft.
Keine Kompatibilitäts-/Sicherheitsbehauptung allein aus Syntaxprüfungen.
Private Sicherungen und Betriebsprotokolle werden nicht veröffentlicht.


## Explizite HumHub-1.19.4-Prüfung – 16.11.2026

Auf Nutzerauftrag wird die vorhandene GitHub-Prüfung um HumHub 1.19.4 am offiziellen Release-Commit `b8881d5ea7ee27384a33adeaa23100c73472c4ce` erweitert (PHP 8.2, 8.3). Bestehende Versionsprüfungen bleiben erhalten. Nur Workflow-Konfiguration, gegebenenfalls Prüfmetadaten und Dokumentation geändert; keine produktive Modul-PHP-, JavaScript-, Schema- oder Installationsänderung.

Quellen am 16.11.2026 geprüft: offizieller Tag v1.19.4 und Core-Konfiguration (Version 1.19.4), CLAUDE.md und docs/develop/module-migrate-1.19.md am obigen Commit. Keine neue HumHub-API eingeführt. Für Reservation bleibt Calendar 1.9.5 (`9d2a8b5da62e34a4ca2495edc6b1f6eb40e4a904`), für Messenger-Lesebestätigung das Originalmodul 3.4.6 (`f1f6af8e2fa19d40d21eace55091122269670552`) unverändert; beide Manifeste erlauben HumHub ab 1.19.

Commits, Pushes und PRs sind ausdrücklich freigegeben; Merge, Release und Deployment sind nicht Teil dieses Auftrags. Ausführung in kurzlebigen GitHub-Umgebungen mit synthetischen Daten. Keine produktive oder lokale MAMP-Installation angefasst. Die tatsächlich abgeschlossenen Tests und Grenzen werden in der PR-Beschreibung mit Run-Links dokumentiert; ein Syntaxcheck allein ist kein Kompatibilitätsnachweis.

Die bestehenden fachlichen Tests werden für die neue Zielversion unverändert ausgeführt. Keine Tests abgeschaltet und keine Modul-Mindestversion angehoben. Basiskontrollen der vorhandenen Workflows bleiben erhalten. Ergebnisse sind bis zum Abschluss der aktuellen PR-Checks ausdrücklich offen.

# OrgMap – Framework-Abgleich und Paketkorrektur

- Grundlage: OrgMap-Arbeitskopie auf `12373f1`, Framework `66ad0f4`, HumHub
  1.19.6 `52e49db` und 1.20-Entwicklungsstand `ac8c819`.
- Select2 im Verbindungsformular durch eine beschriftete native Mehrfachauswahl
  ersetzt, alte Buttonklassen aktualisiert und den Legacy-Uploadpfad mit
  `@root` beziehungsweise dem bisherigen `@webroot` abgeglichen.
- Das private ZIP enthält eine Sperre für destruktive Deinstallation. Sie
  erfüllt die strukturelle Dateiprüfung. Die vollständige Tabellenbereinigung
  nach MG-STRUCT-04 ist bewusst ausgenommen. Bei Updates von sehr alten
  Installationen vor dem Kopieren die dokumentierte Migration-Archivierung
  durchführen, damit alte Dateien erhalten bleiben.
- Admin-Zugriff behält die eigene delegierbare OrgMap-Berechtigung. Die
  Abweichung von der Admin-Basisklasse bleibt offen, bis direkte HTTP-Tests
  mit den vorgesehenen Rollen die wirksamen Regeln belegen.
- 1.20: Quellcodeabgleich mit dem offiziellen Migrationsleitfaden, kein
  Laufzeittest. Die alten Icon- und Menüklassennamen nutzen noch die dokumentierten
  Übergangsklassen. HH-API-001 benötigt die konfigurierte Parser-Umgebung.
- Datenschutz: DP-01 Freitext und Autorenmetadaten, DP-02 Space-/Objektzugriff,
  DP-03 Sichtbarkeit sensibler Freitexte, DP-04 Löschung/Anonymisierung, DP-05
  Fristen, DP-06 Auskunft/Korrektur und DP-08 Protokolle bleiben teilweise oder
  ganz offen. DP-07 externe Bildabrufe sind relevant und offen. DP-09 ist
  mangels eigener Benachrichtigungen nicht zutreffend. DP-10 Gastzugriff ist
  standardmässig aus. DP-11 geschützte Dateien sind abgedeckt, Direktlinks nach
  Rechteentzug bleiben offen. DP-12 Prüfungen nutzen isolierte synthetische
  Daten. DP-13 Betreiberentscheidungen und vollständiger Nachweis bleiben offen.
- Vollständige WCAG-2.2-Prüfung mit Tastatur, Screenreader, Kontrast und Reflow
  bleibt offen.
- Zentraler Runner unter HumHub 1.19.6: 65 Unit-Tests und 360 Assertions
  bestanden, einschliesslich Datensatz- und Dateierhalt beim Deaktivieren.
- Der bestehende Firefox-/Selenium-Browsertest bestand mit 10 Assertions.
- Der Basischeck und die Strukturprüfung des privaten ZIPs bestanden.

## OrgMap 1.4.11 – bestätigte Datenlöschung

Der frühere Sperrhinweis beschreibt den Zwischenstand. Der Release-Build
bietet Systemadministratoren mit «ORG verwalten» einen eigenen bestätigten
Löschschritt. Die normale Deaktivierung erhält OrgMap-Daten.
HumHub 1.19.6: 66 Unit-Tests und 378 Assertions sowie ein Firefox-Test mit
79 Assertions bestanden. Der Firefox-Test lief mit dem lokalen Vorgängerpaket.

## API-Hinweise – 24.12.2026

Ausgangscommit `03ef459dc28ac2bcbf3440607e5dac0ae484bc89`. Vorabnachweis und Quellen im Chat
und in PROJEKT.md. Ausgangslauf
[HumHub AI Basisprüfung](https://github.com/Kilian70/humhub-orgmap/actions/runs/51536286735).

- Bestätigte API-Abkündigung: SpacePresentationHelper::imageUrl() enthielt
  den alten Aufruf getProfileImage() als Rückfall. Seit der deklarierten
  Mindestversion 1.19 steht getImage() zur Verfügung. Der Rückfall entfällt.
  Die beiden Bildtests verwenden die aktuelle API und prüfen das
  Initialisierungsereignis an einem frischen Space.
- IconPicker::widget() (widgets/views/icon-picker.php) ist unter 1.19
  über Select2, Kartik InputWidget und Yii InputWidget von `yii\base\Widget`
  geerbt. Der statische Prüfer indiziert Kartik-Pakete bisher nicht.
  Der UNRESOLVED-Hinweis belegt daher keinen fehlenden Methodenaufruf.
  Der bestehende Aufruf bleibt erhalten; der Kompatibilitätstest prüft
  zusätzlich die Zuordnung von Eingabefeld und Label.
  Der 1.20-Entwicklungsstand bietet eine Übergangsklasse für den alten
  Namespace. Die spätere Umstellung ist vor 1.21 separat zu prüfen.
- Die Kernkonfiguration des unveröffentlichten Commits `ac8c8197ad6dba8529678b02767d0a45461a651d`
  nennt 1.20.0-dev. Die Prüfkonfiguration übernimmt exakt diese Angabe.
  Kein veröffentlichtes 1.20-Release und keine Laufzeitzusage für 1.20.
- Der bestehende Laufzeit-Workflow wird um die tatsächliche 1.19.6-Entwicklerquelle
  und PHP 8.2/8.3/8.5 erweitert. Die vorhandenen Tests für 1.19.3 und 1.19.4
  bleiben bestehen. Resultate folgen aus den GitHub-Läufen dieses Commits.

Die Korrektur betrifft den Bildaufruf; Zugriffsentscheidungen, Datenbank,
Migrationen, Dateispeicherung und neue Berechtigungen sind nicht betroffen.
Die bisherigen offenen Datenschutz-, Barrierefreiheits- und Änderungskennungen
bleiben offen. Keine Änderung an Modulversion oder produktiver Installation.

## Veröffentlichung 1.4.12 – 24.12.2026

Funktionscommit `907d4d07a59dd340b39cacd746fad405e9df18c9`. Die sieben HumHub-/PHP-Kombinationen
bestanden je 67 Tests und 381 Assertions, inklusive Bild-API und Icon-Picker.
API-/Metadaten-/Syntax-, Qualitäts- und Regelstandsprüfung waren erfolgreich.
Die Belege und offenen Laufzeitprüfungen sind in [TESTING-1.4.12.md](../TESTING-1.4.12.md)
dokumentiert. Die Versionsanhebung betrifft Modulmetadaten und Dokumentation.
Die Mindestversion bleibt 1.19. Die 1.20-Prüfung ist ein Quellcodeabgleich.
# Kartenrahmen beim Einpassen des Hintergrundbilds

Basis: OrgMap 1.4.12 (`7b6aa8e`). In Karte und Split wird die vorhandene
Hintergrundfläche einheitlich skaliert und der Rahmen horizontal zentriert.
Der Innenabstand beträgt 24 CSS-Pixel auf dem Desktop und 12 CSS-Pixel im
schmalen Layout. Im mobilen Split steht die Karte unter der Navigation.
Der Bearbeitungsmodus behält seine bisherige Arbeitsfläche. Die Änderung
betrifft ausschliesslich die Kamera und das Layout im Browser, ohne neue
Felder, Netzwerkziele, Rollen oder Datenverarbeitung (DP-01 bis DP-13).

Prüfung im zentralen Labor: HumHub 1.19.6 (`52e49db`), Codeception
`--module orgmap --suite acceptance`. Synthetische Bilder in 1:1 und 16:9,
Desktop und schmales Firefox-Fenster. Keine Produktionsdaten verwendet.
API-Check für 1.19.6 und 1.20.0-dev (`ac8c819`) meldet bestehende Hinweise
zum IconPicker, MenuLink und einem früheren Integrationstest. Kein
1.20-Laufzeittest und keine vollständige WCAG-Abnahme.

## Hintergrundformular

Bei neuen Hintergrundflächen ermittelt der Browser die Bildproportionen.
Der Server begrenzt die Startgrösse auf die Arbeitsfläche und setzt die
Position aus den Abmessungen. Ohne lesbare Bildgrösse dient die Arbeitsfläche
als Vorgabe, das Bild wird proportional darin dargestellt. Bestehende
Hintergründe behalten ihre Position. Die Breite und Höhe können unter
«Erweitert» gezielt geändert werden. Externe Bild-URLs werden bei neuen
Hintergründen zur Grössenermittlung im Browser ohne Referrer geladen (DP-07).
Der Server lädt dafür keine URLs. Weitere Datenschutz-Prüfpunkte sowie
Berechtigungen und Datenmodell sind durch diese Änderung nicht erweitert.

Gemeinsames MAMP-Labor, HumHub 1.19.6: 2 Firefox-Browsertests mit 36
Assertions bestanden. Geprüft wurden Rahmen und Kamerabedienung sowie
Einklappen, Speichern der Startgeometrie und manuelle Grössenänderung bei
unveränderter Position. Die tatsächliche Bildmessung externer URLs wurde im
Speichertest nicht separat verifiziert.

### Ladeanzeige und Seitenverhältnis-Schloss

Basis OrgMap 1.4.13 (`5979774`). Bei neuen Hintergründen sperrt das Formular
Speichern während des externen Bildabrufs. Fehler und das Zeitlimit von acht
Sekunden geben Speichern mit einem Hinweis wieder frei. Unter «Erweitert»
koppelt die optionale Checkbox die Abmessungen für die laufende Bearbeitung.
Es gibt keine neuen Datenfelder und keine zusätzlichen Empfänger (DP-01–13).

Zentraler Firefox-Lauf unter HumHub 1.19.6: 4 Tests, 45 Assertions.
Geprüft wurden Ladesperre, fehlerhafte URL, Grössenkopplung in beide
Richtungen, Freigabe nach Ausschalten sowie das Speichern mit einer echten
HTTPS-Bild-URL. Syntax und Basisprüfung bestanden. Der API-Abgleich meldete
die bestehenden Hinweise zu IconPicker, MenuLink und einem Integrationstest.
# Bestehenden Hintergrund per Bild-URL ersetzen

Basis OrgMap 1.4.14 (`f8b7e9b`). «Bild prüfen» lädt die eingegebene URL
auf ausdrückliche Aktion im Browser ohne Referrer und zeigt Bildmasse,
Seitenverhältnis und einen proportionalen Grössenvorschlag innerhalb der
aktuellen Abmessungen. Erst «Vorgeschlagene Grösse übernehmen» füllt Breite
und Höhe. Speichern verwendet den bestehenden Controller und erhält X und Y.
DP-07 betrifft den bestehenden Bildanbieter und den expliziten Browserabruf.
Die Änderung erweitert weder Datenmodell noch Berechtigungen oder Empfängerkreis.

Gemeinsames MAMP-Labor, HumHub 1.19.6, Firefox/Selenium: 4 Browsertests,
52 Assertions bestanden. Der Austauschtest prüft den defekten Link, 1:1,
die unveränderte Breite vor dem Übernehmen und die gespeicherten Masse und
Koordinaten danach. Der zusätzliche HTTPS-Speichertest betrifft das Anlegen.
Basisprüfung und Syntax bestanden. Der statische API-Abgleich für 1.19.6
und 1.20-dev enthält bestehende Hinweise zu IconPicker, MenuLink und einem
Integrationstest. Keine vollständige WCAG- oder 1.20-Laufzeitabnahme.

## API-Prüfer-Korrektur und automatische Stable-Prüfung – 31.12.2026

Quellen- und Verständnisnachweis: Projektstand `ff52da726f8c1358ac0b2dde25c6d648cea99e9f`, Modulversion 1.4.16, vorhandene feste API-Ziele 1.19.6 (52e49dbab8b0bffd2c32f33b68967f446381e1ee), 1.20.0-dev (ac8c8197ad6dba8529678b02767d0a45461a651d). Gelesen: Projektanweisungen, Projektkontext, Prüfkonfiguration, vorhandene Workflows, zentrale gemeinsame Regeldateien (identische Blobs bzw. modulspezifische Ergänzungen: docs/ai/AKTUALISIERUNG.md:ce1c6c919912, docs/ai/DATENSCHUTZ.md:eb8dfb7ec3c6, docs/ai/PRUEFUNG.md:70b2ec84a385, docs/ai/REGELN.md:c2f07fdf9510, docs/ai/changes.json:618ada5e23e0), [Core-Modulanleitung develop](https://github.com/humhub/humhub/blob/develop/docs/develop/module-development.md), [1.19.6](https://github.com/humhub/humhub/blob/52e49dbab8b0bffd2c32f33b68967f446381e1ee/docs/develop/module-development.md), 1.19-Migrationsanleitung und Kernanweisungen. [Zentrale PR 5](https://github.com/Kilian70/humhub-ai-dev/pull/5), Merge `4c12cef7261fa9df39a97194519e4b19286abeca`: Test-Doubles als Fallback statt Vorrang vor Modulklassen. Alte Prüferkopie per Git-Blob und Sync-Hash verifiziert; nur korrigierte Einzeldatei und deren Sync-Hash übernehmen, keine vollständige Regelsynchronisation und keine offene Änderungskennung als erledigt markieren. [Workplan PR 2](https://github.com/Kilian70/workplan/pull/2) belegt Release-Resolver und Regressionstests. 

Neu: wöchentliche und manuell auslösbare Ermittlung des höchsten veröffentlichten stabilen HumHub-Releases ab 1.19.0 ohne Entwürfe, Beta und RC, Auflösung zum exakten Git-Commit und Protokollierung. API-Ziel nur temporär auf dem GitHub-Runner ändern; bestehende feste API-Ziele bleiben erhalten. Der neue Stable-Job nutzt denselben gepinnten Codeception-Workflow, PHP 8.2/8.3/8.5 und MySQL 8.4 wie der bestehende 1.19.6-Job. Vorhandene feste Prüfziele und Frontend-Regressionen bleiben unverändert. Termin Montag 03:33 UTC. Aktivierung des Wochenplans erst nach freigegebenem Merge. Keine Rückfallprüfung auf alten Release bei Fehler und kein automatisches Zusammenführen, Release oder Deployment.

Lokal geprüft: Python-Syntax, Resolver-Regressionstests, YAML-Verarbeitung, Prüfer-SHA-256 und gemeinsame Commit-Weitergabe. Die reale GitHub-Ausführung und die neuen API-Hinweise sind nach Push anhand des konkreten Runs zu verifizieren; lokale PHP-/MAMP-Runtime nicht verfügbar. Keine Änderungen an Modulcode, Rechte-/Datenflüssen, Modulmetadaten, installierten Instanzen, Mindest-/Maximalversion oder zugesagtem Support. DP-01 bis DP-11 nicht unmittelbar berührt; DP-12/13: isolierte synthetische Testdaten, nachvollziehbare Quellen und keine neuen Schreibrechte. Keine Sicherheits-, Datenschutz- oder Barrierefreiheitsfreigabe.
