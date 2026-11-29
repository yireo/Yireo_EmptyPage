<?php
declare(strict_types=1);

namespace Yireo\EmptyPage\Test\Unit\Controller\Index;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use PHPUnit\Framework\TestCase;
use Yireo\EmptyPage\Controller\Index\Index;

class IndexTest extends TestCase
{
    public function testExecuteReturnsPageFromFactory(): void
    {
        $page = $this->createMock(Page::class);
        $pageFactory = $this->createMock(PageFactory::class);
        $pageFactory->expects($this->once())->method('create')->willReturn($page);

        $this->assertSame($page, (new Index($pageFactory))->execute());
    }

    public function testControllerOnlyHandlesGetRequests(): void
    {
        $interfaces = class_implements(Index::class);

        $this->assertContains(HttpGetActionInterface::class, $interfaces);
        $this->assertNotContains(HttpPostActionInterface::class, $interfaces);
    }
}
