<?php

declare(strict_types=1);

namespace Extcode\CartProducts\Domain\DetailPage;

/*
 * This file is part of the package extcode/cart-products.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Extcode\Cart\Domain\Model\Cart\ProductDetailPage;
use Extcode\CartProducts\Domain\DoctrineRepository\PageRepository;
use Extcode\CartProducts\Domain\Model\Category;
use Extcode\CartProducts\Domain\Model\Product\Product;

final readonly class DetailPageResolver
{
    public const PLUGIN_NAMES = ['ShowProduct', 'ListProducts'];

    public function __construct(
        private PageRepository $pageRepository,
    ) {}

    /**
     * The page and plugin the product was added from are sent by the client,
     * so they are used only if neither a product page nor the category defines
     * the detail page.
     */
    public function resolve(Product $product, int $requestedPageUid, string $requestedPluginName): ?ProductDetailPage
    {
        $productUid = (int)$product->getUid();

        $productPage = $this->pageRepository->getProductPageByProduct($product);
        if (is_array($productPage)) {
            return new ProductDetailPage((int)$productPage['uid']);
        }

        $category = $product->getCategory();
        if ($category instanceof Category && $category->getCartProductShowPid() > 0) {
            return new ProductDetailPage(
                (int)$category->getCartProductShowPid(),
                self::showActionArguments('ShowProduct', $productUid)
            );
        }

        if ($requestedPageUid <= 0) {
            return null;
        }
        if ($requestedPluginName === '') {
            return new ProductDetailPage($requestedPageUid);
        }
        if (in_array($requestedPluginName, self::PLUGIN_NAMES, true)) {
            return new ProductDetailPage(
                $requestedPageUid,
                self::showActionArguments($requestedPluginName, $productUid)
            );
        }

        return null;
    }

    /**
     * @return array<string, array<string, int|string>>
     */
    private static function showActionArguments(string $pluginName, int $productUid): array
    {
        return [
            'tx_cartproducts_' . strtolower($pluginName) => [
                'action' => 'show',
                'controller' => 'Product',
                'product' => $productUid,
            ],
        ];
    }
}
