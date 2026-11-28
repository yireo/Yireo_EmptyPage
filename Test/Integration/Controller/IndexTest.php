<?php
declare(strict_types=1);

namespace Yireo\EmptyPage\Test\Integration\Controller;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\Framework\View\LayoutInterface;
use Magento\TestFramework\TestCase\AbstractController;

/**
 * @magentoAppArea frontend
 * @magentoAppIsolation enabled
 */
class IndexTest extends AbstractController
{
    public function testIfPageIsRendered(): void
    {
        $this->dispatch('yireo_empty/index/index');

        $this->assertSame(200, $this->getHttpResponseCode());
        $this->assertSame('yireo_empty', $this->getRequest()->getRouteName());
        $this->assertSame('index', $this->getRequest()->getControllerName());
        $this->assertSame('index', $this->getRequest()->getActionName());
    }

    public function testIfShortUrlRendersPage(): void
    {
        $this->dispatch('/yireo_empty');

        $this->assertSame(200, $this->getHttpResponseCode());
        $this->assertSame('yireo_empty', $this->getRequest()->getRouteName());
        $this->assertSame('index', $this->getRequest()->getControllerName());
        $this->assertSame('index', $this->getRequest()->getActionName());
    }

    public function testIfEmptyPageLayoutIsUsed(): void
    {
        $this->dispatch('yireo_empty/index/index');

        $layout = $this->_objectManager->get(LayoutInterface::class);
        $this->assertContains('yireo_empty_index_index', $layout->getUpdate()->getHandles());

        $this->assertSame('empty', $layout->getUpdate()->getPageLayout());
        $this->assertMatchesRegularExpression('#<body[^>]+class="[^"]*\bpage-layout-empty\b#', $this->getBody());
    }

    public function testIfPageIsNotIndexedBySearchEngines(): void
    {
        $this->dispatch('yireo_empty/index/index');

        $this->assertStringContainsString('<meta name="robots" content="NOINDEX,NOFOLLOW"', $this->getBody());
    }

    /**
     * @magentoConfigFixture current_store design/search_engine_robots/default_robots INDEX,FOLLOW
     */
    public function testIfRobotsMetaOverridesStoreConfiguration(): void
    {
        $this->dispatch('yireo_empty/index/index');

        $body = $this->getBody();
        $this->assertStringContainsString('<meta name="robots" content="NOINDEX,NOFOLLOW"', $body);
        $this->assertStringNotContainsString('content="INDEX,FOLLOW"', $body);
    }

    public function testIfHeaderAndFooterAreNotRendered(): void
    {
        $this->dispatch('yireo_empty/index/index');

        $body = $this->getBody();
        $this->assertStringNotContainsString('class="page-header"', $body);
        $this->assertStringNotContainsString('class="page-footer"', $body);
        $this->assertStringNotContainsString('class="sections nav-sections"', $body);
    }

    public function testIfPostRequestIsNotFound(): void
    {
        $this->getRequest()->setMethod(HttpRequest::METHOD_POST);
        $this->dispatch('yireo_empty/index/index');

        $this->assert404NotFound();
    }

    private function getHttpResponseCode(): ?int
    {
        $response = $this->getResponse();
        $this->assertInstanceOf(HttpResponse::class, $response);

        return $response->getHttpResponseCode();
    }

    private function getBody(): string
    {
        $response = $this->getResponse();
        $this->assertInstanceOf(HttpResponse::class, $response);

        return (string)$response->getBody();
    }
}
