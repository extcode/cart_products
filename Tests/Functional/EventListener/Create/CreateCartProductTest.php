<?php

declare(strict_types=1);

namespace Extcode\CartProducts\Tests\Functional\EventListener\Create;

/*
 * This file is part of the package extcode/cart-products.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Extcode\Cart\Domain\Model\Cart\Product as CartProduct;
use Extcode\Cart\Domain\Model\Cart\ProductDetailPage;
use Extcode\Cart\Domain\Model\Cart\TaxClass;
use Extcode\CartProducts\Domain\Model\Product\Product;
use Extcode\CartProducts\Event\RetrieveProductsFromRequestEvent;
use Extcode\CartProducts\EventListener\Create\CreateCartProduct;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(CreateCartProduct::class)]
final class CreateCartProductTest extends FunctionalTestCase
{
    private CreateCartProduct $subject;

    protected function setUp(): void
    {
        $this->testExtensionsToLoad[] = 'extcode/cart';
        $this->testExtensionsToLoad[] = 'extcode/cart-products';

        $this->coreExtensionsToLoad[] = 'typo3/cms-reactions';

        parent::setUp();

        $subject = $this->get(CreateCartProduct::class);
        self::assertInstanceOf(CreateCartProduct::class, $subject);
        $this->subject = $subject;
    }

    #[Test]
    public function setsTheDetailPageTheProductWasAddedFrom(): void
    {
        $cartProduct = $this->createCartProduct(
            self::createProduct(),
            ['detailPageUid' => '15', 'detailPluginName' => 'ShowProduct']
        );

        self::assertEquals(
            new ProductDetailPage(15, ['tx_cartproducts_showproduct' => ['action' => 'show', 'controller' => 'Product', 'product' => 2]]),
            ProductDetailPage::fromAdditionals($cartProduct)
        );
    }

    #[Test]
    public function setsNoDetailPageWithoutRequestedPage(): void
    {
        $cartProduct = $this->createCartProduct(self::createProduct(), []);

        self::assertNull(ProductDetailPage::fromAdditionals($cartProduct));
    }

    /**
     * @param array<string, string> $detailPageArguments
     */
    private function createCartProduct(Product $product, array $detailPageArguments): CartProduct
    {
        $extbaseRequestParameters = new ExtbaseRequestParameters();
        $extbaseRequestParameters->setArguments(
            ['product' => '2', 'quantity' => '1'] + $detailPageArguments
        );
        $request = new Request(
            (new ServerRequest('https://example.com/'))->withAttribute('extbase', $extbaseRequestParameters)
        );

        $event = new RetrieveProductsFromRequestEvent($request, [1 => new TaxClass(1, '19 %', 0.19, 'normal')]);
        $event->setProductProduct($product);

        ($this->subject)($event);

        $cartProduct = $event->getCartProduct();
        self::assertInstanceOf(CartProduct::class, $cartProduct);

        return $cartProduct;
    }

    private static function createProduct(): Product
    {
        $product = new Product();
        $product->_setProperty('uid', 2);
        $product->_setProperty('quantityDiscounts', new ObjectStorage());

        return $product;
    }
}
