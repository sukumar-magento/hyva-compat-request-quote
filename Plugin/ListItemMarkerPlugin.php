<?php
/**
 * Copyright © Mage2Expert. All rights reserved.
 */
declare(strict_types=1);

namespace Mage2Expert\HyvaCompatRequestQuote\Plugin;

use Magento\Catalog\Block\Product\AbstractProduct;
use Magento\Catalog\Block\Product\ListProduct;
use Magento\Catalog\Model\Product;
use Magento\CatalogWidget\Block\Product\ProductsList;
use Mage2Expert\RequestQuote\Model\Frontend\Marker;

/**
 * Hyvä renders list items with its own "product_list_item" block (a product view block), so the base
 * module's list plugin cannot tell a category list from other lists. Print the base module's marker for
 * the list the item belongs to, as the base module does on Luma.
 */
class ListItemMarkerPlugin
{
    private const ITEM_BLOCK = 'product_list_item';

    /**
     * @param Marker $marker
     */
    public function __construct(
        private readonly Marker $marker
    ) {
    }

    /**
     * Replace the marker of a Hyvä list item with the one for its list (category / widget)
     *
     * @param AbstractProduct $subject
     * @param string $result
     * @param Product $product
     * @return string
     */
    public function afterGetProductDetailsHtml(AbstractProduct $subject, $result, Product $product)
    {
        if ($subject->getNameInLayout() !== self::ITEM_BLOCK) {
            return $result;
        }
        $parent = $subject->getParentBlock();
        if ($parent instanceof ListProduct) {
            $place = 'category';
        } elseif ($parent instanceof ProductsList) {
            $place = 'widget';
        } else {
            return $result;
        }
        $result = (string)preg_replace('#<span class="m2e-rq-marker"[^>]*></span>#', '', (string)$result);

        return $result . $this->marker->render($product, $place);
    }
}
