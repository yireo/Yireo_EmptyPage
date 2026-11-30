<?php
declare(strict_types=1);

namespace Yireo\EmptyPage\Test\Integration;

use Magento\Framework\Component\ComponentRegistrar;
use Magento\Framework\Module\ModuleList;
use Magento\TestFramework\Helper\Bootstrap;
use PHPUnit\Framework\TestCase;

class ModuleTest extends TestCase
{
    public function testIfModuleIsRegistered(): void
    {
        $paths = (new ComponentRegistrar())->getPaths(ComponentRegistrar::MODULE);
        $this->assertArrayHasKey('Yireo_EmptyPage', $paths);
    }

    public function testIfModuleIsKnownAndEnabled(): void
    {
        $moduleList = Bootstrap::getObjectManager()->create(ModuleList::class);
        $this->assertInstanceOf(ModuleList::class, $moduleList);
        $this->assertTrue($moduleList->has('Magento_Store'));
        $this->assertTrue($moduleList->has('Magento_Theme'));
        $this->assertTrue($moduleList->has('Yireo_EmptyPage'));
    }
}
