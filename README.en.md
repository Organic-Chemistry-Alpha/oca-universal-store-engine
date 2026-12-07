# OCA Universal Store Engine

[Polski](README.md) · [English](README.en.md) · [Deutsch](README.de.md) · [Українська](README.uk.md)

Build a WooCommerce storefront from one engine and 18 interchangeable industry profiles. Select a profile in WordPress to change the collection, categories, photographs and colour palette at the same catalogue URL. Each profile comes with four optional sample products.

**[Download the complete 1.1.1 kit](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/OCA-Store-Kit-1.1.1.zip)** · [Installation and upgrades](INSTALL-EN.md) · [SHA-256 checksums](dist/v1.1.1/SHA256SUMS.txt)

![Fashion storefront on a desktop screen](preview-fashion.webp)

[Preview the ten profiles added in 1.1.0](preview-new-profiles.webp) · [Preview the original eight](preview-profiles.webp)

## Choose a profile

Install WooCommerce, the [engine plugin](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-store-engine.zip) and at least one profile below. The [OCA block theme](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-store-theme.zip) is optional. Open **Tools → OCA Store Engine**, select your industry and click **Zastosuj profil** (Apply profile). The project documentation is available in four languages. The OCA setup panel and sample catalogue use Polish. WordPress and WooCommerce follow the site language.

| Store profile | Example range | Installer |
|---|---|---|
| Luxury fashion | Watches, bags, sunglasses and leather goods | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-luxury-fashion.zip) |
| Beauty and cosmetics | Fragrances, creams, make-up and oils | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-beauty-cosmetics.zip) |
| Home and interiors | Furniture, lighting, decorative objects and textiles | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-home-interior.zip) |
| Electronics and technology | Headphones, keyboards, phones and computers | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-electronics-technology.zip) |
| Sport and fitness | Kettlebells, exercise mats, resistance bands and sports clothing | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-sport-fitness.zip) |
| Automotive | Workshop tools, interior cleaner, microfibre cloths and car mats | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-automotive.zip) |
| Pet supplies | Bowls, rope toys, food and collars | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-pet-shop.zip) |
| Digital products | CSV template, PDF e-book, zipped mini-course and HTML calculator | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-digital-products.zip) |
| Clothing and accessories | Alba T-shirt, Oxford shirt, twill trousers and Rondo cap | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-apparel-accessories.zip) |
| Footwear | Corsa trainers, Nola loafers, Skała hiking boots and Lido sandals | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-footwear.zip) |
| Pharmaceutical catalogue | Illustrative packaging for tablets, syrup, ointment and drops | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-pharmacy.zip) |
| Books, music and film | Illustrated book, vinyl LP, audio CD and Blu-ray film | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-books-music-film.zip) |
| TV, audio and home appliances | Panorama 43 TV, Stal kettle, Duo toaster and Fala radio | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-av-appliances.zip) |
| Sportswear | Running top, Sprint shorts, leggings and windbreaker | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-sportswear.zip) |
| Groceries | Rolled oats, honey, fusilli and apples | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-groceries.zip) |
| Smartphones and accessories | Nova 6 phone, matching case, USB-C cable and charger | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-smartphones-accessories.zip) |
| Jewellery | Hoop earrings, pendant necklace, cuff bracelet and silver ring | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-jewellery.zip) |
| Children’s products | Stacking toy, muslin swaddle, silicone bib and backpack | [Download ZIP](https://github.com/Organic-Chemistry-Alpha/oca-universal-store-engine/releases/download/v1.1.1/oca-profile-kids-essentials.zip) |

## How the catalogue works

- The engine creates a catalogue page and a category tree. Two independent options let you import the sample products and set the catalogue as the home page.
- Category filters narrow the collection. Typing in the search box filters the current page. Submitting the form searches the full collection. Prices, stock, product pages, the cart, checkout and orders come from WooCommerce.
- Physical samples use the store’s weight unit. The four virtual products include downloadable files and skip shipping. The pharmaceutical profile illustrates dosage forms and packaging with four unpriced catalogue entries that cannot be purchased.
- Twelve sample products across apparel, footwear, sportswear and jewellery have four size variations each. Each variation has its own SKU, price and availability.
- Switching profiles moves previously published samples to drafts. Switching back restores the samples the engine had paused, with their original IDs. Manual edits are retained. Assign your own products to a profile category to include them in the storefront.

## Source and build

| Directory | Contents |
|---|---|
| [engine](engine) | Profile switching, importer, catalogue search and OCA checkout steps for carts requiring shipping |
| [profiles](profiles) | 18 JSON manifests, photographs and sample downloads |
| [theme](theme) | Block theme with store header, cart and page templates |
| [tools](tools) | Plugin registration template and reproducible Python 3 build |
| [tests](tests) | WP-CLI integration test for a disposable installation |
| [dist/v1.1.1](dist/v1.1.1) | Installers, complete kit and SHA-256 checksums |

To change the sample range, edit `profiles/<profile>/profile.json`. Images and downloadable samples are stored beside it. From the repository root, run `python3 tools/build.py`. In `dist/v1.1.1`, run `sha256sum -c SHA256SUMS.txt` to verify the output.

## Verification and credits

The 1.1.0 engine was tested on WordPress 7.1.5, WooCommerce 11.3.1, PHP 8.4.27 and MariaDB 11.8.9. An upgrade from 1.0.0 retained all 32 original product IDs and a manually edited price. The integration test covered 18 profiles, 72 products and 48 variations. All ten new profiles were selected in the admin panel. On a 390 px viewport, the EU 39 shoe variation was added to a guest cart and its ID verified. The 1.1.1 kit adds multilingual documentation and contains the same 20 component installers.

To repeat the integration test, activate WooCommerce, the engine and all 18 profile plugins on a disposable WordPress site. Run `OCA_DISPOSABLE_TEST=1 wp eval-file tests/profiles.php`. The test imports products, switches profiles and edits a sample price.

The engine uses the public OCA Community Store block theme and modules developed for organicchemistryalpha.com. Store owners configure their own payments, taxes and carriers.

[Upstream project](https://github.com/Organic-Chemistry-Alpha/organic-chemistry-alpha-community-store) · [Credits and asset notices](NOTICES.en.md) · [GPL-2.0-or-later licence](LICENSE)
