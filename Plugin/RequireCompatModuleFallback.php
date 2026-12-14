<?php

declare(strict_types=1);

namespace RunAsRoot\EuWarrantyHyva\Plugin;

use Magento\Framework\Module\PackageInfo;

/**
 * Hyvä registers its module in src/, where Magento cannot see the package's composer.json.
 */
class RequireCompatModuleFallback
{
    /**
     * Keep module:disable from removing the fallback while our template depends on it.
     *
     * @param PackageInfo $subject
     * @param array $result
     * @param string $moduleName
     * @return array
     */
    public function afterGetRequire(PackageInfo $subject, array $result, string $moduleName): array
    {
        if ($moduleName === 'RunAsRoot_EuWarrantyHyva' && !in_array('Hyva_CompatModuleFallback', $result, true)) {
            $result[] = 'Hyva_CompatModuleFallback';
        }

        return $result;
    }
}
