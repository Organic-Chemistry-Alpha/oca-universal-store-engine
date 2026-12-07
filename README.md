# OCA Universal Store Engine

Jeden silnik WooCommerce i osiem wymiennych konfiguracji branżowych. W panelu wybierasz branżę, a ta sama strona sklepu wczytuje jej kolekcję, kategorie, zdjęcia oraz paletę kolorów. Każdy profil zawiera cztery opcjonalne produkty z cenami demonstracyjnymi i atrybutami zapisanymi w WooCommerce.

**[Pobierz kompletny zestaw 1.0.0](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/OCA-Store-Kit-1.0.0.zip)** · [Instalacja krok po kroku](INSTALL-PL.md) · [Sumy kontrolne](dist/SHA256SUMS.txt)

![Widok przykładowego sklepu z modą na komputerze](preview-fashion.webp)

[Zobacz osiem witryn z instalacji testowej](preview-profiles.webp)

## Paczki instalacyjne

Zainstaluj WooCommerce, następnie [wtyczkę silnika](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-store-engine.zip) i jeden wybrany profil. [Wspólny motyw blokowy](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-store-theme.zip) jest opcjonalny. W panelu **Narzędzia → OCA Store Engine** wybierz branżę i kliknij **Zastosuj profil**.

| Konfiguracja | Przykłady asortymentu | Instalator |
|---|---|---|
| Luxury Fashion Store | Zegarki, Torebki, Okulary, Galanteria skórzana, Biżuteria, Odzież | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-luxury-fashion.zip) |
| Beauty & Cosmetics Store | Perfumy, Kremy, Makijaż, Olejki, Pielęgnacja | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-beauty-cosmetics.zip) |
| Home & Interior Store | Meble, Oświetlenie, Dekoracje, Tekstylia, Wyposażenie wnętrz | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-home-interior.zip) |
| Electronics & Technology Store | Słuchawki, Akcesoria komputerowe, Smartfony, Komputery, Elektronika użytkowa | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-electronics-technology.zip) |
| Sport & Fitness Store | Sprzęt siłowy, Maty treningowe, Akcesoria fitness, Odzież sportowa | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-sport-fitness.zip) |
| Automotive Store | Narzędzia, Kosmetyki samochodowe, Akcesoria pielęgnacyjne, Wyposażenie auta, Części samochodowe | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-automotive.zip) |
| Pet Shop | Miski i wyposażenie, Zabawki, Karmy, Akcesoria spacerowe | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-pet-shop.zip) |
| Digital Products Store | Szablony, E-booki, Kursy, Oprogramowanie i paczki ZIP | [Pobierz ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.0.0/oca-profile-digital-products.zip) |

## Jak działa sklep

- Wtyczka tworzy stronę z katalogiem i drzewo kategorii. Zaznaczenie odpowiednich pól dodatkowo importuje przykłady i ustawia katalog jako stronę startową.
- Katalog ma filtrowanie kategorii, szybkie wyszukiwanie na aktualnej stronie i wyszukiwanie całej kolekcji po zatwierdzeniu formularza. Ceny i dostępność pobiera z WooCommerce. Karta produktu, koszyk, kasa i zamówienia korzystają z natywnego WooCommerce.
- Siedem profili używa produktów fizycznych z masą przeliczaną na jednostkę sklepu. Wariant cyfrowy dostarcza cztery rzeczywiste pliki demonstracyjne: szablon CSV, e-book PDF, minikurs ZIP i kalkulator HTML w ZIP. Produkty cyfrowe mają włączone pobieranie i pomijają wysyłkę.
- Po zmianie profilu poprzednie przykłady trafiają do szkiców. Gdy wracasz, silnik przywraca wcześniej opublikowane przykłady z tymi samymi identyfikatorami. Ceny, zmienione nazwy i zdjęcia pozostają edytowalne. Własne produkty włączysz do kolekcji przez przypisanie kategorii.
- Sklep i treści demonstracyjne tego wydania są w języku polskim. Nazwy profili odpowiadają ośmiu branżom. WordPress i WooCommerce używają ustawień języka danej witryny.

## Kod źródłowy

| Folder | Zawartość |
|---|---|
| [engine](engine) | Przełączanie profili, import produktów, katalog, wyszukiwarka i kasa etapowa OCA dla koszyków z wysyłką |
| [profiles](profiles) | Osiem manifestów JSON, materiały graficzne i próbki do pobierania |
| [theme](theme) | Motyw blokowy z nagłówkiem sklepu, koszykiem i szablonami |
| [tools](tools) | Szablon rejestracji profilu i powtarzalne budowanie paczek za pomocą Pythona 3 |
| [tests](tests) | Test integracyjny profili do uruchomienia przez WP-CLI na jednorazowej instalacji |
| [dist](dist) | Wszystkie instalatory, zestaw zbiorczy i SHA-256 |

Aby zmienić ofertę startową, edytuj `profiles/<branża>/profile.json`. Zdjęcia i pliki znajdują się obok manifestu. Uruchom `python3 tools/build.py` z głównego katalogu repozytorium. Na systemie z narzędziem sha256sum wejdź do katalogu `dist` i wykonaj `sha256sum -c SHA256SUMS.txt`.

## Testy i pochodzenie

Wersję 1.0.0 sprawdzono na czystej instalacji WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4.27 i MariaDB 11.8.9. Zainstalowano paczki przez instalator WordPressa i przełączono wszystkie osiem branż w panelu. Sprawdzono 32 produkty, zdjęcia, atrybuty, masy lub pliki, ponowny import i powrót do zmodyfikowanej ceny. W przeglądarce przetestowano wyszukiwanie, kategorię, dodanie produktu do koszyka i układ o szerokości 390 px. Testowe zamówienie cyfrowe nadało dostęp do pliku PDF. Pobrany plik był identyczny bajt po bajcie z oryginałem.

Test integracyjny wymaga jednorazowej instalacji WordPressa z aktywnym WooCommerce, silnikiem i ośmioma wtyczkami profilowymi. Polecenie `OCA_DISPOSABLE_TEST=1 wp eval-file tests/profiles.php` przełącza profile, importuje produkty i modyfikuje cenę przykładu. Użyj wyłącznie bazy przeznaczonej do testów.

Podstawą są publiczny motyw oraz moduły OCA Community Store, wyprowadzone z organicchemistryalpha.com. To wydanie zawiera branżowe katalogi demonstracyjne. Płatności, podatki i przewoźników konfiguruje właściciel swojej instalacji.

[Projekt bazowy](https://github.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store) · [Autorstwo zasobów](NOTICES.md) · [Licencja GPL-2.0-or-later](LICENSE)
