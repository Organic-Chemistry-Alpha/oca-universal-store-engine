# Einen Shop mit Branchenprofil einrichten

[Polski](INSTALL-PL.md) · [English](INSTALL-EN.md) · [Deutsch](INSTALL-DE.md) · [Українська](INSTALL-UK.md)

Vorausgesetzt werden WordPress ab 6.9, PHP ab 8.3 und MySQL oder MariaDB mit InnoDB-Tabellen. Sichere einen bestehenden Shop, bevor du das Theme oder die Startseite wechselst. Das OCA-Einrichtungsmenü und der Beispielkatalog sind auf Polnisch. Die polnischen Schaltflächen sind unten mit Übersetzung angegeben.

1. Entpacke **OCA-Store-Kit-1.1.1.zip** auf deinem Computer oder Smartphone. Die enthaltenen ZIP-Dateien werden einzeln in WordPress installiert.
2. Installiere und aktiviere WooCommerce unter **Plugins → Neues Plugin hinzufügen**. Wähle Land und Währung des Shops. Die Beispielpreise wurden für PLN angelegt. Bei einer anderen Shopwährung bleiben die Zahlenwerte gleich.
3. Lade unter **Plugins → Neues Plugin hinzufügen → Plugin hochladen** die Datei **oca-store-engine.zip** hoch und aktiviere das Plugin. Installiere und aktiviere anschließend die gewünschte Datei **oca-profile-….zip**. Mehrere Profil-Plugins können gleichzeitig aktiviert sein.
4. Das optionale OCA-Theme installierst und aktivierst du unter **Design → Themes → Neues Theme hinzufügen → Theme hochladen** mit **oca-store-theme.zip**. Auch ein WooCommerce-kompatibles Theme, das den Seiteninhalt ausgibt, kann den Katalog anzeigen.
5. Öffne **Werkzeuge → OCA Store Engine** und wähle eine Branche. Mit **Dodaj cztery przykładowe produkty** importierst du vier Beispielprodukte samt Fotos. Das zweite Kontrollkästchen legt den Katalog als Startseite fest. Klicke auf **Zastosuj profil** (Profil anwenden), dann auf **Otwórz witrynę sklepu** (Shop öffnen). Behältst du die bestehende Startseite, ist der Katalog unter einer eigenen Adresse erreichbar. Mit dem Shortcode `[oca_storefront]` kannst du ihn auch auf einer Seite einbinden.
6. Unter **Produkte → Kategorien** findest du die Kategorien der Branche. Ordne eigene Produkte der Hauptkategorie oder einer Unterkategorie zu, damit sie im Katalog erscheinen. Bearbeite Beschreibungen, Preise, Fotos, Eigenschaften und Downloads direkt am WooCommerce-Produkt. Die Merkmale der Beispiele sind als lokale Produkteigenschaften hinterlegt.
7. Richte für physische Waren Versandzonen, Versandarten und Preise ein. Prüfe für digitale Produkte unter **WooCommerce → Einstellungen → Produkte → Herunterladbare Produkte** die Zugriffsrechte. Ersetze die vier öffentlichen Beispieldateien durch eigene Dateien in einem geschützten WooCommerce-Verzeichnis. Ergänze Steuern, Zahlungsarten, Anbieterangaben und Shopbedingungen. Gib eine Testbestellung im Testmodus deines Zahlungsanbieters auf.

## Branche wechseln und zurückwechseln

Aktiviere das nächste Profil-Plugin und wähle es unter **Werkzeuge → OCA Store Engine**. Der Katalog behält seine Adresse und zeigt die Kategorien der neuen Branche. Veröffentlichte Beispielprodukte des vorherigen Profils werden zu Entwürfen. Beim Zurückwechseln veröffentlicht die Engine die von ihr ausgeblendeten Beispiele wieder. Kategorien und Sichtbarkeit eigener Produkte im allgemeinen WooCommerce-Shop steuerst du selbst. Bisherige Bestellungen und manuelle Änderungen an den Beispielen bleiben erhalten. Der Import erkennt ein Beispiel auch dann wieder, wenn du den Namen oder die Artikelnummer (SKU) geändert hast. Verwendet ein eigenes Produkt bereits eine Beispiel-SKU, meldet das Menü den Konflikt. Ändere die SKU des eigenen Produkts oder übernimm das Profil ohne Beispielimport.

Wähle ein anderes Profil, bevor du das aktuelle Profil-Plugin deaktivierst. Deaktivierst du es zuerst, bleiben die Inhalte in WordPress erhalten. Im Katalog erscheint ein Hinweis, bis du das Plugin wieder aktivierst. Die frühere Startseite kannst du unter **Einstellungen → Lesen** wählen. Fehlende Shop-, Warenkorb- oder Kassenseiten kannst du unter **WooCommerce → Status → Werkzeuge** anlegen.

## Aktualisierung von 1.1.0

Die neuen Anleitungen kannst du sofort verwenden. Alle 20 Komponenten haben in beiden Ausgaben dieselben Prüfsummen.

## Aktualisierung von 1.0.0

1. Lade das Paket 1.1.1 herunter und entpacke es. Lade zuerst **oca-store-engine.zip** hoch und bestätige, dass die installierte Version durch die hochgeladene ersetzt werden soll. Plugin-Kennung und Einstellungen bleiben erhalten. Aktiviere erst danach ein neues Profil.
2. Das bisherige Theme und die acht ursprünglichen Profile kannst du weiterverwenden. Installiere das gewünschte zusätzliche Profil und wähle es unter **Werkzeuge → OCA Store Engine**. Die Katalogadresse bleibt erhalten.
3. Den Preis und Lagerbestand einer bestimmten Größe änderst du unter **Produktdaten → Varianten** an der jeweiligen SKU. Es gilt die Shopwährung. Die vier Verpackungsmuster des pharmazeutischen Profils haben keinen Preis und können nicht gekauft werden.
