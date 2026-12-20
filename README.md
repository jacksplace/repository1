# Minimal Elementor – WordPress-thema

Een lichtgewicht, minimalistisch WordPress-thema dat als schone basis dient voor **Elementor** (gratis en Pro).

## Kenmerken

- **Elementor Theme Builder** – registreert alle locaties (header, footer, single, archive). Maak je een header of footer in Elementor Pro, dan vervangt die automatisch de thema-header/footer.
- **Geen opgelegde lay-out op Elementor-pagina's** – pagina's die met Elementor zijn gebouwd krijgen geen container of titel van het thema; Elementor bepaalt alles.
- **Paginasjablonen**
  - *Canvas (leeg)* – geen header en footer, ideaal voor landingspagina's.
  - *Volledige breedte* – met header/footer, zonder container en titel.
  - (Elementor's eigen *Elementor Canvas* en *Elementor Full Width* werken ook.)
- Logo, hoofdmenu, footermenu, footer-widgets, uitgelichte afbeeldingen, responsive embeds, WooCommerce-ondersteuning.
- Netjes ogende fallback voor blog, archief, zoeken, 404 en reacties.
- Nederlandstalig, vertaalbaar (`minimal-elementor` text domain).

## Snelheid

Getest met Lighthouse op een kale WordPress-installatie: **100** voor Performance, Accessibility en SEO, en 0 render-blokkerende bestanden.

- **Geen externe CSS- of JS-bestanden van het thema.** De basis-CSS (~3 KB geminificeerd) staat inline in de `<head>`. De CSS voor blog en archief (~2 KB) komt er alleen bij op pagina's die niet met Elementor zijn gebouwd. Het menuscript (± 300 bytes) wordt alleen ingevoegd als de thema-header met menu echt wordt getoond.
- **Geen Gutenberg-CSS op Elementor-pagina's** (`wp-block-library`, `global-styles`, `classic-theme-styles`). Op gewone pagina's laadt WordPress alleen de CSS van blokken die echt gebruikt worden.
- **WordPress opgeschoond:** geen emoji-script, geen oEmbed-discovery, geen overbodige `<head>`-tags (RSD, WLW, generator, shortlink) en XML-RPC staat uit.
- **Systeemfonts**: er worden geen webfonts geladen.
- De uitgelichte afbeelding van een bericht (meestal het LCP-element) laadt direct met `fetchpriority="high"`; andere afbeeldingen laden lazy (standaard in WordPress).
- **Snelle Elementor-instellingen** bij activatie, alleen als je ze nog niet zelf hebt ingesteld: `font-display: swap`, Google Fonts lokaal hosten (ook AVG-vriendelijk), inline SVG-iconen, geoptimaliseerde markup, element-cache, Flexbox-containers en lazy-loaded achtergronden. Geen Font Awesome 4-shim.

Elk onderdeel kun je apart uitzetten via de filter `minimal_elementor_performance` (zie `inc/performance.php`).

## SEO

- Semantische HTML5 met één `<h1>` per pagina, ook op een blog als voorpagina. Op Elementor-pagina's voegt het thema geen eigen koppen toe.
- **Meta description**: uit de samenvatting, de berichttekst, de beschrijving van een categorie/tag/auteur of de slogan van de site.
- **Open Graph en Twitter Cards** voor mooie previews op social media, met de uitgelichte afbeelding (of het logo).
- **Schema.org JSON-LD**: `Organization` (met logo), `WebSite` (met zoekfunctie) en `BlogPosting` op berichten.
- `noindex` op bijlagepagina's en gepagineerde reactiepagina's. Zoekresultaten staan al standaard op noindex in WordPress.
- **Werkt samen met SEO-plugins**: is Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework of Slim SEO actief, dan schakelt het thema zijn eigen tags automatisch uit. Zo ontstaan er nooit dubbele tags. Zelf uitzetten kan met `add_filter( 'minimal_elementor_seo', '__return_false' );`.

**Aanbevolen buiten het thema:** een cacheplugin of servercache (bijv. LiteSpeed Cache of WP Rocket), gzip/brotli-compressie en een lange cachetijd voor statische bestanden. Dat zijn serverinstellingen die een thema niet kan regelen. Gebruik ook WebP/AVIF-afbeeldingen.

## Installatie

1. Zip de map `minimal-elementor` (of download de zip).
2. WordPress → **Weergave → Thema's → Nieuw thema → Thema uploaden**.
3. Activeer het thema en installeer/activeer **Elementor**.
4. Optioneel: stel in Elementor → *Site Settings* je kleuren, typografie en containerbreedte in.

Bij activatie zet het thema Elementor's standaard-kleur- en typografieschema's uit, zodat Elementor's eigen Site Settings leidend zijn.

## Structuur

```
minimal-elementor/
├── style.css               Thema-header
├── functions.php           Theme supports, menu's, Elementor-locaties
├── header.php / footer.php Met Elementor Theme Builder-fallback
├── index.php               Blog / archief / zoeken
├── page.php / single.php   Pagina's en berichten
├── 404.php, comments.php
├── template-parts/         Berichtkaart voor overzichten
├── templates/              Canvas- en volledige-breedte-sjabloon
├── inc/template-tags.php   Kleine helpers
├── inc/performance.php     Snelheidsoptimalisaties
├── inc/seo.php             Meta tags, Open Graph, schema.org
└── assets/                 base.css, content.css en navigation.js
```

## Aanpassen

De basisstijlen gebruiken CSS-variabelen bovenin `assets/css/base.css` (`--me-color-*`, `--me-container`, `--me-font`). Pas die aan voor pagina's die niet in Elementor zijn gebouwd. Voor uitgebreide aanpassingen is een child theme aan te raden.
