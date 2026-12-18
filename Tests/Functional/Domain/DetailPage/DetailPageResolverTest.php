<?php

declare(strict_types=1);

namespace Extcode\CartProducts\Tests\Functional\Domain\DetailPage;

/*
 * This file is part of the package extcode/cart-products.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

use Codappix\Typo3PhpDatasets\PhpDataSet;
use Extcode\Cart\Domain\Model\Cart\ProductDetailPage;
use Extcode\CartProducts\Domain\DetailPage\DetailPageResolver;
use Extcode\CartProducts\Domain\Model\Category;
use Extcode\CartProducts\Domain\Model\Product\Product;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

#[CoversClass(DetailPageResolver::class)]
final class DetailPageResolverTest extends FunctionalTestCase
{
    private DetailPageResolver $subject;

    protected function setUp(): void
    {
        $this->testExtensionsToLoad[] = 'extcode/cart';
        $this->testExtensionsToLoad[] = 'extcode/cart-products';

        $this->coreExtensionsToLoad[] = 'typo3/cms-reactions';

        parent::setUp();

        (new PhpDataSet())->import([
            'pages' => [
                [
                    'uid' => 1,
                    'pid' => 0,
                    'title' => 'Root',
                    'doktype' => PageRepository::DOKTYPE_DEFAULT,
                ],
                [
                    'uid' => 20,
                    'pid' => 1,
                    'title' => 'Product page',
                    'doktype' => 183,
                    'cart_products_product' => 1,
                ],
            ],
        ]);

        $subject = $this->get(DetailPageResolver::class);
        self::assertInstanceOf(DetailPageResolver::class, $subject);
        $this->subject = $subject;
    }

    #[Test]
    public function returnsTheProductPage(): void
    {
        self::assertEquals(
            new ProductDetailPage(20),
            $this->subject->resolve(self::createProduct(1, 30), 40, 'ListProducts')
        );
    }

    #[Test]
    public function returnsTheShowPageOfTheCategory(): void
    {
        self::assertEquals(
            new ProductDetailPage(30, self::showActionArguments('tx_cartproducts_showproduct', 2)),
            $this->subject->resolve(self::createProduct(2, 30), 40, 'ListProducts')
        );
    }

    #[Test]
    public function returnsTheRequestedPageWithTheRequestedPlugin(): void
    {
        self::assertEquals(
            new ProductDetailPage(40, self::showActionArguments('tx_cartproducts_listproducts', 2)),
            $this->subject->resolve(self::createProduct(2, 0), 40, 'ListProducts')
        );
    }

    #[Test]
    public function returnsTheRequestedPageWithoutPlugin(): void
    {
        self::assertEquals(
            new ProductDetailPage(40),
            $this->subject->resolve(self::createProduct(2, 0), 40, '')
        );
    }

    #[Test]
    public function returnsNullForAnUnknownPlugin(): void
    {
        self::assertNull(
            $this->subject->resolve(self::createProduct(2, 0), 40, 'Unknown')
        );
    }

    #[Test]
    public function returnsNullWithoutRequestedPage(): void
    {
        self::assertNull(
            $this->subject->resolve(self::createProduct(2, 0), 0, 'ListProducts')
        );
    }

    private static function createProduct(int $uid, int $categoryShowPid): Product
    {
        $category = new Category();
        $category->_setProperty('cartProductShowPid', $categoryShowPid);

        $product = new Product();
        $product->_setProperty('uid', $uid);
        $product->setCategory($category);

        return $product;
    }

    /**
     * @return array<string, array<string, int|string>>
     */
    private static function showActionArguments(string $pluginNamespace, int $productUid): array
    {
        return [
            $pluginNamespace => [
                'action' => 'show',
                'controller' => 'Product',
                'product' => $productUid,
            ],
        ];
    }
}
