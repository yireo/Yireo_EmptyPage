<?php
declare(strict_types=1);

namespace Yireo\EmptyPage\Test\Integration;

use Magento\Framework\App\Route\ConfigInterface;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

/**
 * @magentoAppArea frontend
 */
class RouteTest extends TestCase
{
    public function testIfFrontendRouteIsRegistered(): void
    {
        $routeConfig = Bootstrap::getObjectManager()->get(ConfigInterface::class);
        $this->assertInstanceOf(ConfigInterface::class, $routeConfig);

        $this->assertSame('yireo_empty', $routeConfig->getRouteFrontName('yireo_empty', 'frontend'));
        $this->assertContains('Yireo_EmptyPage', $routeConfig->getModulesByFrontName('yireo_empty', 'frontend'));
    }
}
