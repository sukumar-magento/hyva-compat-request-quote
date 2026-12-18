<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatRequestQuote\Plugin;

use Magento\Catalog\Block\Product\Price;
use Magento\Catalog\Model\Product;
use Mage2Expert\RequestQuote\Model\Frontend\HidePriceRenderer;
use Mage2Expert\RequestQuote\Model\HidePrice;

/**
 * Hyvä prints the product page price with its own "product.info.price" block instead of the price render
 * chain the base module hooks into. Show the base module's Hide Price output there, as it does on Luma.
 */
class ProductPriceHidePlugin
{
    private const PRICE_BLOCK = 'product.info.price';

    /**
     * @param HidePrice $hidePrice
     * @param HidePriceRenderer $renderer
     */
    public function __construct(
        private readonly HidePrice $hidePrice,
        private readonly HidePriceRenderer $renderer
    ) {
    }

    /**
     * Replace the product page price when the base module hides it
     *
     * @param Price $subject
     * @param string $result
     * @return string
     */
    public function afterToHtml(Price $subject, $result)
    {
        if ($subject->getNameInLayout() !== self::PRICE_BLOCK) {
            return $result;
        }
        $product = $subject->getProduct();
        if (!$product instanceof Product || !$this->hidePrice->isPriceHidden($product)) {
            return $result;
        }
        return $this->renderer->render($product);
    }
}
