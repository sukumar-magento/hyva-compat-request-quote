# Mage2Expert Request A Quote – Hyvä Compatibility

Makes [Mage2Expert Request A Quote](https://magentoexpert.co.in/extensions/request-quote.html) work on stores that use the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features: quote carts, quote requests and their lifecycle (approval,
expiry, editing, cancelling, ordering), quote prices, custom fields, Hide Price rules, price requests, emails,
PDFs, the admin and the APIs. Its storefront uses RequireJS / jQuery widgets and Luma templates, which this module
replaces on Hyvä with Tailwind templates and small vanilla JavaScript that call the same controllers:

- **Product page**: "Add to Quote" button that sends the selected options and quantity (simple, configurable,
  bundle, grouped and other product types); "Update Quote" when a quote cart item is configured.
- **Category, search and widget product lists**: "Add to Quote" buttons, also for products loaded later (AJAX
  lists, infinite scroll, sliders). Add to Cart, Wishlist and Compare are hidden where the base settings ask for it.
- **Mini quote** in the header: item count, items with quantity update, edit and remove, subtotal and a link to
  the quote cart.
- **Quote cart**: items with requested price, note and quantity, contact details for guests, custom fields,
  remarks, shipping estimate and Submit Quote Request.
- **Shopping cart**: "Request a Quote for These Products" button.
- **My Quotes** in the customer account: quote list (with merge and Move to Cart) and quote view with Move to
  Cart, Move to Checkout, Edit Quote, Cancel Quote and Download PDF, with confirmation dialogs.
- **Hide Price**: the base module's "Get a Quote" link replaces the price on product pages and lists, and the
  price request form opens in a popup.
- The base module's Luma stylesheet and RequireJS components are not loaded on Hyvä.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Request A Quote](https://magentoexpert.co.in/extensions/request-quote.html) (`mage2expert/module-request-quote`) 1.x
- Hyvä Theme 1.3 or later

## Installation

```bash
composer require mage2expert/hyva-compat-request-quote
bin/magento setup:upgrade
bin/magento cache:flush
```

Rebuild your Hyvä theme's styles afterwards (`npm run build` in `web/tailwind` of your theme).

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
