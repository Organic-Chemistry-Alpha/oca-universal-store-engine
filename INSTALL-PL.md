# Zainstaluj wybraną branżę

[Polski](INSTALL-PL.md) · [English](INSTALL-EN.md) · [Deutsch](INSTALL-DE.md) · [Українська](INSTALL-UK.md)

Pakiet przeznaczony jest dla WordPressa z WooCommerce. Przygotuj WordPress 6.9 lub nowszy, PHP 8.3 lub nowszy i bazę MySQL/MariaDB z tabelami InnoDB. Wydanie sprawdzano na zestawie opisanym w README repozytorium. Na istniejącym sklepie wykonaj kopię zapasową przed zmianą motywu lub strony startowej.

1. Rozpakuj **OCA-Store-Kit-1.1.1.zip** na komputerze lub telefonie. Wewnątrz są mniejsze ZIP-y, które wgrywasz do WordPressa osobno.
2. W **Wtyczki → Dodaj wtyczkę** zainstaluj i włącz WooCommerce. Skonfiguruj kraj i walutę. Przykładowe ceny przygotowano dla PLN. Przy innej walucie przykłady otrzymają te same wartości liczbowe w walucie sklepu.
3. W **Wtyczki → Dodaj wtyczkę → Wyślij wtyczkę na serwer** zainstaluj i włącz **oca-store-engine.zip**. Tą samą drogą zainstaluj i włącz wybrany **oca-profile-….zip**. Możesz włączyć kilka paczek profilowych równocześnie.
4. Jeśli chcesz użyć motywu OCA, w **Wygląd → Motywy → Dodaj motyw → Wyślij motyw** zainstaluj i włącz **oca-store-theme.zip**. Rdzeń działa również z motywami wyświetlającymi treść strony i obsługującymi WooCommerce.
5. Otwórz **Narzędzia → OCA Store Engine**. Wybierz branżę. Zaznacz **Dodaj cztery przykładowe produkty**, jeśli chcesz załadować zdjęcia i demonstracyjną ofertę. Drugie pole ustawia katalog jako stronę główną. Kliknij **Zastosuj profil**, a następnie **Otwórz witrynę sklepu**. Bez przejęcia strony głównej katalog ma własny adres. Możesz też osadzić skrót `[oca_storefront]` na stronie.
6. W **Produkty → Kategorie** znajdziesz drzewo danej branży. Swoim produktom przypisz kategorię główną lub jej podkategorię, aby pojawiły się w katalogu. Treść, ceny, zdjęcia, atrybuty i pliki edytuj na kartach WooCommerce. Parametry przykładowe są lokalnymi atrybutami kart produktów.
7. Dla fizycznych towarów ustaw strefy, metody i stawki wysyłki. Dla plików przejrzyj **WooCommerce → Ustawienia → Produkty → Produkty do pobrania** i ustawienia dostępu. Zastąp publiczne próbki własnymi plikami w chronionym katalogu WooCommerce. Uzupełnij podatki, płatności, dane sprzedawcy i treści regulaminowe własnego sklepu. Wykonaj zamówienie testowe w trybie testowym operatora płatności.

## Zmiana branży i powrót

Włącz kolejną wtyczkę profilową i wybierz ją w tym samym panelu. Strona katalogu zachowuje adres i pokazuje produkty nowej gałęzi kategorii. Opublikowane przykłady poprzedniej branży przechodzą do szkiców. Gdy wracasz, silnik wznawia te przykłady, które sam wcześniej ukrył. Własne produkty i ich widoczność w ogólnym sklepie WooCommerce są zarządzane przez sprzedawcę. Historyczne zamówienia i ręczne zmiany w przykładach pozostają zapisane. Kolejny import rozpoznaje przykłady po identyfikatorze, nawet po zmianie nazwy lub SKU. Jeżeli własny produkt już używa przykładowego SKU, panel zgłosi kolizję. Zmień SKU własnego produktu lub użyj konfiguracji bez importu przykładów.

Przed wyłączeniem aktywnej wtyczki branżowej wybierz kolejny profil. Po wyłączeniu aktywnej wtyczki jej treść pozostaje w WordPressie, a katalog pokaże komunikat o przygotowaniu. Ponowne włączenie przywraca profil. Poprzednią stronę startową możesz wybrać w **Ustawienia → Czytanie**. W razie braku stron systemowych użyj **WooCommerce → Status → Narzędzia** do utworzenia stron sklepu, koszyka i kasy.

## Aktualizacja z 1.1.0

Jeśli sklep korzysta już z zestawu 1.1.0, możesz od razu użyć nowych instrukcji. Wszystkie 20 instalatorów ma te same sumy kontrolne w obu wydaniach.

## Aktualizacja z 1.0.0

1. Pobierz i rozpakuj zestaw 1.1.1. W panelu wgraj nową wersję wtyczki **oca-store-engine.zip** i wybierz **Zastąp obecnie zainstalowaną przesłaną wersją**. Identyfikator wtyczki i ustawienia pozostają te same. Zrób to przed włączeniem nowych profili.
2. Możesz zachować dotychczasowy motyw i osiem profili 1.0.0. Zainstaluj tylko potrzebną nową wtyczkę branżową. Wybierz ją w **Narzędzia → OCA Store Engine**. Dotychczasowy katalog pozostaje pod własnym adresem do czasu zastosowania nowej branży.
3. Na karcie produktu z rozmiarami w **Produkty → Dane produktu → Warianty** ustaw cenę lub zapas dla konkretnego SKU. Przykładowe ceny są w walucie skonfigurowanej w sklepie. Cztery przykłady w profilu farmaceutycznym są makietami bez cen i bez możliwości zakupu.
