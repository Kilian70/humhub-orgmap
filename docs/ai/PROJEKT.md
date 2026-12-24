# OrgMap – Hintergrund-Bedienhilfe

Stand:08.11.2026. Beauftragte gezielte Bedienverbesserung, kein vollständiger Audit.
Basis: stabile OrgMap1.4.7, GitHub-main Commit
170ba897ad02f80120fdee3e66152ae0fed507b4.
Veröffentlichtes Paket vom08.11.2026:
orgmap-1.4.7-humhub-1.18-1.19-20261108.zip,
SHA2561801f661e4b2aa78b4303685b1522832a8f79517f79b01531b362e6ffbe04a14.

## Ziel und Quellen

Lokaler Zielstand: HumHub1.19.3, PHP8.3.30, MySQL8.0.44, Firefox159.0.1.
Core v1.19.3: 54c5447961d05e319d124d8d000fe3ca560e9e44.
Offizielles Installationspaket SHA256:
012d7f53b6b3c8131ac8a33ee3231edd84deef5385aa3225be86733aa2d75a1a,
geprüft anhand https://api.humhub.com/v1/core/releases.

Gelesen am08.11.2026:
- Kilian70/humhub-ai-dev Commit3bfc6461247834453b0e261f7bd8dacd9da69f72:
  README, AGENTS, docs/REGELN, docs/QUELLEN, docs/VERSIONEN, docs/PRUEFUNG.
- humhub/humhub v1.19.3: CLAUDE.md, MIGRATE-DEV.md,
  docs/develop/module-migrate-1.19.md; passende Core-Klassen
  helpers/Html.php, widgets/form/ActiveForm.php, MigrateController,
  MigrationService, Codeception-Actor und User-LoginCest.
- Offizielles Beispiel humhub/example-basic, master am08.11.2026:
  module.json (minVersion1.18), views/index/index.php (Asset-/View-Konventionen).
- Gemeinsame Testregeln und drei Testanleitungen des lokalen Labors.

## Änderung und Grenzen

Nur views/admin/form.php ändert das Laufzeitverhalten: Warnung für verborgenes
gewähltes Bild, explizite Bildanzeige-Schaltfläche, Positionswarnung und klare
Beschriftungen. Keine automatische Korrektur beim Öffnen. Keine Änderung an
anderen Knoten, Datenbanken, Berechtigungen, Uploads, CSRF oder Migrationen.
Texte über Yii::t/Html::encode; Korrekturbutton type=button.
Die vorhandene POST-Aktion zum gemeinsamen Einpassen bleibt unverändert.

Einordnung: freiwillige Bedienverbesserung. Der Farbmodus funktioniert wie
vorgesehen; er ist kein belegter Core-API-Fehler. Die frühere abgeschnittene
Anordnung war live reproduzierbar. Die Hinweise machen solche Einstellungen
sichtbar, ohne bestehende Layouts automatisch umzubauen. Vue ist hierfür
nicht erforderlich. Andere Auditbereiche liegen ausserhalb dieses Auftrags.

Die aktuelle Veröffentlichung enthält die Laboranpassung ihrer alten Tests
bereits. Der eigene frühere Entwurf dieser Testanpassung wird nicht übernommen.
Neue Regressionstests prüfen die Formularhilfe im echten Firefox.
Version für die ausdrücklich beauftragte Veröffentlichung:1.4.8; Mindestversion unverändert.
Keine neue Laufzeitbehauptung für HumHub1.18.


## Explizite HumHub-1.19.4-Prüfung – 16.11.2026

Auf Nutzerauftrag wird die vorhandene GitHub-Prüfung um HumHub 1.19.4 am offiziellen Release-Commit `b8881d5ea7ee27384a33adeaa23100c73472c4ce` erweitert (PHP 8.2, 8.3). Bestehende Versionsprüfungen bleiben erhalten. Nur Workflow-Konfiguration, gegebenenfalls Prüfmetadaten und Dokumentation geändert; keine produktive Modul-PHP-, JavaScript-, Schema- oder Installationsänderung.

Quellen am 16.11.2026 geprüft: offizieller Tag v1.19.4 und Core-Konfiguration (Version 1.19.4), CLAUDE.md und docs/develop/module-migrate-1.19.md am obigen Commit. Keine neue HumHub-API eingeführt. Für Reservation bleibt Calendar 1.9.5 (`9d2a8b5da62e34a4ca2495edc6b1f6eb40e4a904`), für Messenger-Lesebestätigung das Originalmodul 3.4.6 (`f1f6af8e2fa19d40d21eace55091122269670552`) unverändert; beide Manifeste erlauben HumHub ab 1.19.

Commits, Pushes und PRs sind ausdrücklich freigegeben; Merge, Release und Deployment sind nicht Teil dieses Auftrags. Ausführung in kurzlebigen GitHub-Umgebungen mit synthetischen Daten. Keine produktive oder lokale MAMP-Installation angefasst. Die tatsächlich abgeschlossenen Tests und Grenzen werden in der PR-Beschreibung mit Run-Links dokumentiert; ein Syntaxcheck allein ist kein Kompatibilitätsnachweis.

## API-Prüfung OrgMap 1.4.11 – 2026-12-24

Ausgangscommit `03ef459dc28ac2bcbf3440607e5dac0ae484bc89`, Mindestversion HumHub 1.19 laut module.json.
Zentraler Regelstand `353b67e65ad5b8ff1f69e4a91d66463baf51150d`.
Aktuelle installierte Umgebung nicht ermittelt.

Gelesene Quellen (24.12.2026):

- [HumHub 1.19.0](https://github.com/humhub/humhub/tree/8f22a72361841404b3b442306126650fc0f8153b), 1.19.3 `54c5447961d05e319d124d8d000fe3ca560e9e44`,
  1.19.4 `b8881d5ea7ee27384a33adeaa23100c73472c4ce` und [1.19.6](https://github.com/humhub/humhub/tree/52e49dbab8b0bffd2c32f33b68967f446381e1ee):
  CLAUDE.md, MIGRATE-DEV.md, module-development.md, module-migrate-1.19.md,
  ContentContainerActiveRecord::getImage(), Space::getProfileImage(), IconPicker
  und die Core-Konfiguration. getImage() steht bereits ab 1.19.0 zur Verfügung.
- [HumHub 1.20.0-dev](https://github.com/humhub/humhub/tree/ac8c8197ad6dba8529678b02767d0a45461a651d):
  Kernkonfiguration, CLAUDE.md, module-migrate-1.20.md, ContentContainerActiveRecord,
  IconPicker im alten und neuen Namespace. Der alte Picker ist im Entwicklungsstand
  eine Übergangsklasse und laut Leitfaden bis 1.20 verfügbar.
- Die Composer-Lockdateien der 1.19-Ziele und die geerbte Widget-Methode:
  [Select2](https://github.com/kartik-v/yii2-widget-select2/blob/4b8ef7dd9780531fc997fa23a53a38a1f7674bec/src/Select2.php),
  [Kartik InputWidget](https://github.com/kartik-v/yii2-krajee-base/blob/5c095126d1be47e0bb1f92779b7dc099f6feae31/src/InputWidget.php),
  [Yii InputWidget](https://github.com/yiisoft/yii2-framework/blob/b900eecdb225041a4c4e0f5e0e5336f606a23bdb/widgets/InputWidget.php)
  und [Yii Widget::widget](https://github.com/yiisoft/yii2-framework/blob/b900eecdb225041a4c4e0f5e0e5336f606a23bdb/base/Widget.php).
- Offizielles Modul [Polls](https://github.com/humhub/polls/tree/ac5bd4496d9d84a58a9ba6a5fa0c8378c8673bb2):
  module.json und widgets/views/form.php zeigen das HumHub-Widget-Muster für 1.19.
- Offizielle [Codeception-Vorlage](https://github.com/humhub/module-coding-standards/blob/e834750c27074b0e7d4c08ddbebf911bd26c5dfa/.github/workflows/codeception-base.yml):
  GitHub-Tests mit isolierter Datenbank und Entwicklerquellen.

Prüfziele: bestehende 1.19.3- und 1.19.4-Laufzeittests plus 1.19.6
(PHP 8.2, 8.3, 8.5). Der unveröffentlichte Entwicklungsstand 1.20.0-dev
bleibt ein statisches Prüfziel. Mindest- und Modulversion bleiben bestehen.
