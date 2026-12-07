# Install an industry storefront

[Polski](INSTALL-PL.md) · [English](INSTALL-EN.md) · [Deutsch](INSTALL-DE.md) · [Українська](INSTALL-UK.md)

Use WordPress 6.9 or later, PHP 8.3 or later and MySQL or MariaDB with InnoDB tables. Back up an existing store before changing its theme or home page. WordPress menu names below are in English. The OCA setup panel and sample catalogue are in Polish.

1. Extract **OCA-Store-Kit-1.1.1.zip** on your computer or phone. The ZIP files inside are separate WordPress installers.
2. In **Plugins → Add New Plugin**, install and activate WooCommerce. Choose the store country and currency. Sample prices were prepared in PLN. If the store uses another currency, it keeps the same numerical amounts in that currency.
3. In **Plugins → Add New Plugin → Upload Plugin**, install and activate **oca-store-engine.zip**. Use the same steps to install and activate your chosen **oca-profile-….zip**. Several profile plugins can be active at once.
4. To use the optional OCA theme, install and activate **oca-store-theme.zip** via **Appearance → Themes → Add New → Upload Theme**. You can also use a WooCommerce-compatible theme that renders page content.
5. Open **Tools → OCA Store Engine** and choose a profile. Select **Dodaj cztery przykładowe produkty** to import the four sample products and their photos. The second checkbox makes the catalogue your home page. Click **Zastosuj profil** (apply profile), then **Otwórz witrynę sklepu** (open storefront). If you keep your current home page, the catalogue has its own URL. You can also add the shortcode `[oca_storefront]` to a page.
6. Open **Products → Categories**. Assign your products to the profile’s main category or one of its subcategories to include them in the catalogue. Edit descriptions, prices, photos, attributes and downloads on the WooCommerce product pages. Sample specifications are stored as local product attributes.
7. For physical goods, configure shipping zones, methods and rates. For digital goods, review **WooCommerce → Settings → Products → Downloadable products**, check the access settings and replace the four public sample files with your own files in a protected WooCommerce directory. Configure taxes, payment methods, seller details and shop policies. Place a test order using your payment provider’s test mode.

## Switch profiles and restore a previous storefront

Activate another profile plugin and select it in **Tools → OCA Store Engine**. The catalogue keeps its URL and shows the new category tree. The engine moves published samples from the previous profile to drafts. Switching back restores the samples the engine had hidden. You control the visibility and categories of your own products in the main WooCommerce shop. Past orders and manual edits to samples are retained. The importer identifies a sample even if you have renamed it or changed its SKU. If a separate product already uses a sample SKU, the panel reports the conflict. You can change that product’s SKU or apply the profile without importing samples.

Select another profile before deactivating the current profile plugin. If you deactivate it first, WordPress retains its content and the catalogue shows a preparation message. Reactivate the plugin to restore the storefront. To restore your previous home page, use **Settings → Reading**. For missing shop, cart or checkout pages, go to **WooCommerce → Status → Tools** and use the page creation tool.

## Upgrade from 1.1.0

You can use the new guides immediately. All 20 component installers have the same checksums in both releases.

## Upgrade from 1.0.0

1. Download and extract kit 1.1.1. Upload **oca-store-engine.zip** and choose **Replace current with uploaded** before activating a new profile. The engine keeps its plugin identity and settings.
2. You can keep your existing theme and the original eight profiles. Install the additional profile you need and select it in **Tools → OCA Store Engine**. The existing catalogue keeps its address.
3. To edit a size-specific SKU, open the product and go to **Product data → Variations** to change its price or stock. Prices use the store currency. The four pharmaceutical samples are unpriced packaging mock-ups and cannot be purchased.
