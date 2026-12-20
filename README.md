# Minimal Elementor – WordPress-thema

Een lichtgewicht, minimalistisch WordPress-thema dat als schone basis dient voor **Elementor** (gratis en Pro).

## Kenmerken

- **Elementor Theme Builder** – registreert alle locaties (header, footer, single, archive). Maak je een header of footer in Elementor Pro, dan vervangt die automatisch de thema-header/footer.
- **Geen opgelegde lay-out op Elementor-pagina's** – pagina's die met Elementor zijn gebouwd krijgen geen container of titel van het thema; Elementor bepaalt alles.
- **Paginasjablonen**
  - *Canvas (leeg)* – geen header en footer, ideaal voor landingspagina's.
  - *Volledige breedte* – met header/footer, zonder container en titel.
  - (Elementor's eigen *Elementor Canvas* en *Elementor Full Width* werken ook.)
- **Minimaal gewicht** – één klein CSS-bestand (~8 KB) en één klein script voor het mobiele menu, zonder jQuery.
- Logo, hoofdmenu, footermenu, footer-widgets, uitgelichte afbeeldingen, responsive embeds, WooCommerce-ondersteuning.
- Netjes ogende fallback voor blog, archief, zoeken, 404 en reacties.
- Nederlandstalig, vertaalbaar (`minimal-elementor` text domain).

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
└── assets/                 theme.css en navigation.js
```

## Aanpassen

De basisstijlen gebruiken CSS-variabelen bovenin `assets/css/theme.css` (`--me-color-*`, `--me-container`, `--me-font`). Pas die aan voor pagina's die niet in Elementor zijn gebouwd. Voor uitgebreide aanpassingen is een child theme aan te raden.
