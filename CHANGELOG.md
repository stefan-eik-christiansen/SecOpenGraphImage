# Changelog

## [1.0.5] - 2026-11-28

- added: plugin icon

## [1.0.4] - 2026-08-30

- Änderung Namespace

## [1.0.3] - 2026-08-26

- Landingpage-Bildauflösung vollständig auf Twig umgestellt: Die Media-ID wird direkt aus `page.landingPage.translated.customFields.sec_open_graph_image_media` gelesen.
- Das ausgewählte Landingpage-Medium wird mit Shopwares Storefront-Twig-Funktion `searchMedia()` aufgelöst.
- Der bisherige `LandingPageLoadedEvent`-Subscriber wurde entfernt; damit entfällt die fehleranfällige Übergabe des Mediums über eine Page-Extension.
- Die Bildauflösung erfolgt einmal in `layout_head_inner` und wird anschließend für `og:image`, `twitter:image` und `meta[itemprop="image"]` wiederverwendet.
- Kategorie-Anzeigebilder und Shopwares Logo-Fallback bleiben unverändert erhalten.

## [1.0.2] - 2026-08-26

- Landingpage-Bildauflösung repariert: Das Medien-Zusatzfeld wird nun über `getTranslatedCustomFieldsValue()` aus den übersetzten Landingpage-Custom-Fields gelesen.
- `layout_head_meta_tags_image_meta` ergänzt, sodass Kategorie-Anzeigebild bzw. Landingpage-Vorschaubild auch für `<meta itemprop="image">` verwendet werden.
- Bestehende Ausgabe für `og:image` und `twitter:image` unverändert beibehalten.
- Shopwares Logo-Fallback bleibt erhalten, wenn kein passendes Kategorie- oder Landingpage-Bild gesetzt ist.

## [1.0.1] - 2026-08-26

- Installation repariert: `CustomFieldInstaller` wird während des Plugin-Lifecycles nicht mehr aus dem noch nicht neu aufgebauten Plugin-Service-Container geladen.
- Lifecycle verwendet stattdessen direkt den bereits verfügbaren Shopware-Core-Service `custom_field_set.repository` und erzeugt daraus die Installer-Hilfsklasse.
- Nicht mehr benötigte Symfony-Service-Registrierung für `CustomFieldInstaller` entfernt.

## [1.0.0] - 2026-08-26

- Erste Version für Shopware 6.6.
- Zusatzfeld-Set **Open Graph Eigenschaften** für Landingpages hinzugefügt.
- Medienfeld **Open Graph Vorschaubild ( og:image )** für Landingpages hinzugefügt.
- Serverseitige Auflösung der konfigurierten Landingpage-Media-ID zu einer Media-Entity ergänzt.
- Kategorie-Anzeigebild als `og:image` und `twitter:image` eingebunden.
- Landingpage-Vorschaubild als `og:image` und `twitter:image` eingebunden.
- Shopwares bestehender Bild-Fallback bleibt erhalten, wenn kein eigenes Bild gesetzt ist.
- Installation und Updates des Zusatzfeld-Sets idempotent umgesetzt.
- Zusatzfeld-Set als pluginverwaltetes globales Set angelegt; Werte bleiben auf Landingpages normal editierbar.
