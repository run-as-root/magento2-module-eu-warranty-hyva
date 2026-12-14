# EU Warranty for Hyvä

<p>
  <picture>
    <source media="(prefers-reduced-motion: no-preference)" srcset="docs/images/eu-warranty-hyva-hero.svg">
    <img src="docs/images/eu-warranty-hyva-hero.png" alt="A Hyvä shop window displaying the EU legal guarantee notice" width="1280">
  </picture>
</p>

Show the EU legal guarantee notice on a Hyvä storefront. This module replaces the Luma page template with a Tailwind template that centers the notice, scales it to fit the screen and adds an external-link icon to the full text.

<p>
  <a href="docs/images/hyva-desktop.png"><img src="docs/images/hyva-desktop.png" width="64%" alt="Hyvä desktop with the English notice and a link to the full legal guarantee information"></a>
  <a href="docs/images/hyva-mobile.png"><img src="docs/images/hyva-mobile.png" width="32%" alt="Hyvä mobile with the German notice, translated heading and external-link icon"></a>
</p>

*Hyvä 1.5.5 on Magento 2.4.9 · English desktop 1024 × 980 and German mobile 390 × 844. Select a screenshot to enlarge it.*

## Installation

With Hyvä Theme installed, run these commands from the Magento project root. Composer installs the [base module](https://github.com/run-as-root/magento2-module-eu-warranty) and Hyvä’s compatibility fallback. The fallback includes the module in the Tailwind configuration from version 1.1.2 onwards.

> On 0.10.1, [install the fallback explicitly](https://github.com/run-as-root/magento2-module-eu-warranty-hyva/issues/2) with `composer require hyva-themes/magento2-compat-module-fallback` before enabling the modules.

```bash
composer require run-as-root/module-eu-warranty-hyva
bin/magento module:enable RunAsRoot_EuWarranty Hyva_CompatModuleFallback RunAsRoot_EuWarrantyHyva
bin/magento setup:upgrade
bin/magento hyva:config:generate
```

Run `npm run build` in your active theme’s `web/tailwind` directory, then run `bin/magento cache:flush` from the Magento root.

## What it does

Open **Stores > Configuration > General > EU Warranty Information**. Choose **Notice Language** for the store view, set **Notice Page > Enabled** to **Yes** and save. Visit `/eu-warranty` and add a link to it in your navigation or footer.

The [base module](https://github.com/run-as-root/magento2-module-eu-warranty#configuration) controls the route, page title, heading, language and [order emails](https://github.com/run-as-root/magento2-module-eu-warranty#order-confirmation-email). There are no additional Hyvä settings. Luma store views keep the original template.

## Verify the storefront

Open `/eu-warranty` on a Hyvä store view. Check for an external-link icon next to the full-text link and a border around the notice. On mobile, the image should fit without horizontal scrolling.

Hyvä’s `CompatModuleRegistry` selects [the Hyvä template](view/frontend/templates/notice/page.phtml) through [the fallback registration](etc/frontend/di.xml). If the icon is missing, check that `Hyva_CompatModuleFallback` is enabled. If the icon appears but the notice is oversized, check that `app/etc/hyva-themes.json` includes the compatibility module and rebuild the theme CSS.

## Customizing

To override the markup in a Hyvä child theme, copy the template to `RunAsRoot_EuWarranty/templates/notice/page.phtml` in that theme. Hyvä looks up the original module’s template name first.

## License

OSL-3.0
