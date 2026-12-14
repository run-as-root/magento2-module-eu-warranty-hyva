<?php

declare(strict_types=1);

namespace RunAsRoot\EuWarrantyHyva\Test\Unit\Plugin;

use Magento\Framework\Module\PackageInfo;
use PHPUnit\Framework\TestCase;
use RunAsRoot\EuWarrantyHyva\Plugin\RequireCompatModuleFallback;

class RequireCompatModuleFallbackTest extends TestCase
{
    public function testAddsTheMissingFallbackOnlyForTheWarrantyCompatibilityModule(): void
    {
        $plugin = new RequireCompatModuleFallback();
        $packages = $this->createStub(PackageInfo::class);
        $original = ['RunAsRoot_EuWarranty', null];
        $expected = ['RunAsRoot_EuWarranty', null, 'Hyva_CompatModuleFallback'];

        self::assertSame($expected, $plugin->afterGetRequire($packages, $original, 'RunAsRoot_EuWarrantyHyva'));
        self::assertSame($expected, $plugin->afterGetRequire($packages, $expected, 'RunAsRoot_EuWarrantyHyva'));
        self::assertSame($original, $plugin->afterGetRequire($packages, $original, 'Other_Module'));
    }
}
