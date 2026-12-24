# OrgMap 1.4.12 – Prüfstand

Die Laufzeitprüfungen vom 24.12.2026 beziehen sich auf den Funktionscommit
[`907d4d07a59dd340b39cacd746fad405e9df18c9`](https://github.com/Kilian70/humhub-orgmap/commit/907d4d07a59dd340b39cacd746fad405e9df18c9).
Die Veröffentlichung übernimmt dessen PHP-, JavaScript- und CSS-Dateien
bytegenau. Der Release-Commit aktualisiert Versionsmetadaten und Dokumentation.

| HumHub | PHP | Unit-Tests | Assertions |
| --- | --- | ---: | ---: |
| 1.19.3 | 8.2, 8.3 | je 67 | je 381 |
| 1.19.4 | 8.2, 8.3 | je 67 | je 381 |
| 1.19.6 | 8.2, 8.3, 8.5 | je 67 | je 381 |

Die Laufzeitmatrix einschliesslich Frontend-Regressionsprüfungen, Bild-API
und Icon-Picker ist erfolgreich. Die API-/Metadaten-/Syntaxprüfung, die
Qualitätsprüfung und die Prüfung des zentralen Regelstands sind erfolgreich.
Die Links führen zu den jeweiligen CI-Läufen des Funktionscommits.

- [HumHub-Laufzeittests](https://github.com/Kilian70/humhub-orgmap/actions/runs/51537730811)
- [HumHub AI Basisprüfung](https://github.com/Kilian70/humhub-orgmap/actions/runs/51537729107)
- [Regelstand](https://github.com/Kilian70/humhub-orgmap/actions/runs/51537729050)
- [Qualitätsprüfung](https://github.com/Kilian70/humhub-orgmap/actions/runs/51537729087)

HumHub 1.20.0-dev wurde statisch gegen Kerncommit
[`ac8c8197ad6dba8529678b02767d0a45461a651d`](https://github.com/humhub/humhub/commit/ac8c8197ad6dba8529678b02767d0a45461a651d)
geprüft. Der Hinweis zu `IconPicker::widget()` im statischen Prüfer ist
durch die fehlende Kartik-Indexierung erklärbar. Der Laufzeittest unter
1.19 prüft den tatsächlichen Picker. Die künftige Ablösung der
`MenuLink`-Übergangsklasse ist vor HumHub 1.21 erneut zu prüfen.
Die Laufzeitprüfung für 1.20 bleibt offen.

Das Installationspaket enthält den Stammordner `orgmap/`. Die
Mindestversion ist HumHub 1.19. Gegenüber 1.4.11 ist keine neue
Datenbankmigration erforderlich. Hinweise zur Sicherung und Installation
stehen in [INSTALLATION-UPGRADE.md](../INSTALLATION-UPGRADE.md).
