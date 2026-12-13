<?php

declare(strict_types=1);

namespace Extcode\CartProducts\EventListener\Create;

/*
 * This file is part of the package extcode/cart-products.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Extcode\Cart\Domain\Model\Cart\Product;
use Extcode\Cart\Domain\Model\Cart\ProductImage;
use Extcode\CartProducts\Domain\DetailPage\DetailPageResolver;
use Extcode\CartProducts\Event\RetrieveProductsFromRequestEvent;

class CreateCartProduct
{
    public function __construct(
        private readonly DetailPageResolver $detailPageResolver,
    ) {}

    public function __invoke(RetrieveProductsFromRequestEvent $event): void
    {
        $request = $event->getRequest();
        $productProduct = $event->getProductProduct();
        $taxClasses = $event->getTaxClasses();
        $frontendUserGroupIds = $event->getFrontendUserGroupIds();

        $cartProduct = new Product(
            'CartProducts',
            (int)$request->getArgument('product'),
            $productProduct->getSku(),
            $productProduct->getTitle(),
            $productProduct->getPrice(),
            $taxClasses[$productProduct->getTaxClassId()],
            (int)$request->getArgument('quantity'),
            $productProduct->getIsNetPrice(),
            $event->getCartFeVariant()
        );

        $cartProduct->setMaxNumberInCart($productProduct->getMaxNumberInOrder());
        $cartProduct->setMinNumberInCart($productProduct->getMinNumberInOrder());

        $cartProduct->setSpecialPrice($productProduct->getBestSpecialPrice($frontendUserGroupIds));
        $cartProduct->setQuantityDiscounts($productProduct->getQuantityDiscountArray($frontendUserGroupIds));

        $cartProduct->setStock($productProduct->getStock());
        $cartProduct->setHandleStock($productProduct->isHandleStock());
        $cartProduct->setHandleStockInVariants($productProduct->isHandleStockInVariants());

        $cartProduct->setServiceAttribute1($productProduct->getServiceAttribute1());
        $cartProduct->setServiceAttribute2($productProduct->getServiceAttribute2());
        $cartProduct->setServiceAttribute3($productProduct->getServiceAttribute3());

        $firstImageUid = $productProduct->getFirstImage()?->getUid();
        if ($firstImageUid !== null) {
            (new ProductImage($firstImageUid))->addTo($cartProduct);
        }

        $this->detailPageResolver->resolve(
            $productProduct,
            $request->hasArgument('detailPageUid') ? (int)$request->getArgument('detailPageUid') : 0,
            $request->hasArgument('detailPluginName') ? (string)$request->getArgument('detailPluginName') : ''
        )?->addTo($cartProduct);

        if ($productProduct->getProductType() === 'virtual' || $productProduct->getProductType() === 'downloadable') {
            $cartProduct->setIsVirtualProduct(true);
        }

        $event->setCartProduct($cartProduct);
    }
}
