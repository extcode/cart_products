<?php

declare(strict_types=1);

namespace Extcode\CartProducts\Tests\Acceptance;

/*
 * This file is part of the package extcode/cart-products.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Extcode\CartProducts\Tests\Acceptance\Support\Tester;

class CartLinksToProductDetailPageCest
{
    public function testCartLinksToThePageTheProductWasAddedFrom(Tester $I): void
    {
        $I->amOnUrl('http://127.0.0.1:8080/product?tx_cartproducts_showproduct%5Baction%5D=show&tx_cartproducts_showproduct%5Bcontroller%5D=Product&tx_cartproducts_showproduct%5Bproduct%5D=2&cHash=36af38e6c5bbac81dcd80c3a3c53f4a1');
        $this->addToCart($I, 2);

        $I->amOnUrl('http://127.0.0.1:8080/cart');
        $I->click('Simple Product 2', '.product-name');

        $I->waitForText('Simple Product 2', 5, 'h1');
        $I->seeInCurrentUrl('/product?');
        $I->seeInCurrentUrl('tx_cartproducts_showproduct%5Bproduct%5D=2');
    }

    public function testCartLinksToTheProductPage(Tester $I): void
    {
        $I->amOnUrl('http://127.0.0.1:8080/detail-page-for-simple-product-with-detail-page');
        $this->addToCart($I, 12);

        $I->amOnUrl('http://127.0.0.1:8080/cart');
        $I->seeLink('Simple Product With Detail Page', '/detail-page-for-simple-product-with-detail-page');
    }

    private function addToCart(Tester $I, int $productUid): void
    {
        $I->click('#product-' . $productUid . '.add-to-cart-form input.btn[type="submit"]');
        $I->waitForText('Item was added to cart.', 5, '#product-' . $productUid . ' .form-message .form-success');
    }
}
