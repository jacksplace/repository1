# Minimal Elementor – child theme van Hello Elementor

Een child theme van **[Hello Elementor](https://wordpress.org/themes/hello-elementor/)**, geoptimaliseerd voor **snelheid** en **SEO**.

Hello Elementor levert de basis: de templates, header en footer, de koppeling met de Elementor Theme Builder en de instellingen. Hello wordt onderhouden door het Elementor-team en krijgt automatische updates via wordpress.org. Dit child theme verandert niets aan de opmaak van Hello. Het voegt alleen optimalisaties toe, zodat die bij een update van Hello niet verloren gaan.

## Installatie

1. Installeer het thema **Hello Elementor** (Weergave → Thema's → Nieuw thema → zoek op "Hello Elementor"). Activeren is niet nodig.
2. Zip de map `minimal-elementor` (of download de zip) en upload die via **Weergave → Thema's → Nieuw thema → Thema uploaden**.
3. Activeer **Minimal Elementor**.
4. Installeer en activeer **Elementor**.

Kom je van een ander thema? Na het activeren zet het thema een paar snelle standaardinstellingen voor Elementor (zie hieronder). Instellingen die je zelf al hebt gekozen worden niet overschreven.

## Gemeten resultaat

Getest op een kale WordPress-installatie met Lighthouse. De opmaak is daarbij pixel voor pixel gelijk aan die van Hello (desktop en mobiel).

| | Hello Elementor | Minimal Elementor |
|---|---|---|
| Render-blokkerende CSS-bestanden | 3 | **0** |
| Verzoeken (Elementor-pagina) | 6 | **2** |
| First Contentful Paint | 1,1 s | **0,8 s** |
| Lighthouse SEO | 91 | **100** |
| Lighthouse Accessibility (blog) | 95 | **100** |

## Snelheid

- **CSS van Hello inline:** de drie losse CSS-bestanden van Hello (reset, theme, header-footer) worden vervangen door één `<style>`-blok in de `<head>`. De browser kan dan meteen tekenen.
- **Geen overbodige CSS:** levert Elementor Pro zowel de header als de footer, dan wordt de header/footer-CSS van Hello helemaal weggelaten. Op pagina's die met Elementor zijn gebouwd laadt geen Gutenberg-CSS (`wp-block-library`, `global-styles`, `classic-theme-styles`). Op andere pagina's laadt WordPress alleen de CSS van blokken die echt gebruikt worden.
- **WordPress opgeschoond:** geen emoji-script, geen oEmbed-discovery, geen overbodige `<head>`-tags (RSD, WLW, generator, shortlink) en XML-RPC staat uit.
- **Snelle Elementor-instellingen** bij activatie (alleen als je ze nog niet zelf hebt ingesteld): `font-display: swap`, Google Fonts lokaal hosten (ook AVG-vriendelijk), inline SVG-iconen, geoptimaliseerde markup, element-cache, Flexbox-containers en lazy-loaded achtergronden. Geen Font Awesome 4-shim.

Elk onderdeel kun je apart uitzetten via de filter `minimal_elementor_performance` (zie `inc/performance.php`).

## SEO

- **Meta description**: uit de samenvatting, de berichttekst, de beschrijving van een categorie/tag/auteur of de slogan van de site. Hello zet alleen een description als er een samenvatting is.
- **Open Graph en Twitter Cards** voor mooie previews op social media, met de uitgelichte afbeelding (of het logo).
- **Schema.org JSON-LD**: `Organization` (met logo), `WebSite` (met zoekfunctie) en `BlogPosting` op berichten.
- **Alt-tekst** voor uitgelichte afbeeldingen in overzichten die er geen hebben (de titel van het bericht).
- `noindex` op bijlagepagina's en gepagineerde reactiepagina's. Zoekresultaten staan al standaard op noindex in WordPress.
- **Werkt samen met SEO-plugins**: is Yoast, Rank Math, AIOSEO, SEOPress, The SEO Framework of Slim SEO actief, dan schakelt het thema zijn eigen tags automatisch uit, net als de description-tag van Hello. Zo ontstaan er nooit dubbele tags. Zelf uitzetten kan met `add_filter( 'minimal_elementor_seo', '__return_false' );`.

**Aanbevolen buiten het thema:** een cacheplugin of servercache (bijv. LiteSpeed Cache of WP Rocket), gzip/brotli-compressie en een lange cachetijd voor statische bestanden. Dat zijn serverinstellingen die een thema niet kan regelen. Gebruik ook WebP/AVIF-afbeeldingen.

## Structuur

```
minimal-elementor/
├── style.css            Thema-header (Template: hello-elementor) + ruimte voor eigen CSS
├── functions.php        Laadt de modules, helpers
├── inc/performance.php  Snelheidsoptimalisaties
├── inc/seo.php          Meta tags, Open Graph, schema.org
└── screenshot.png
```

## Aanpassen

- **Eigen CSS**: zet die onderaan in `style.css`. Het thema zet hem automatisch inline in de pagina. Staat er alleen commentaar in, dan wordt er niets geladen.
- **Eigen PHP**: voeg functies toe aan `functions.php`. Hello biedt veel filters (bijv. `hello_elementor_page_title`, `hello_elementor_viewport_content`). Zie de [documentatie van Hello](https://github.com/elementor/hello-theme).
- Pas nooit bestanden van Hello zelf aan: die gaan bij een update verloren.
