<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Plugin\Catalog\Block\Product\View;

use Magento\Catalog\Block\Product\View\Attributes;
use Walkwizus\AttributePosition\Api\AttributePositionRepositoryInterface;

class AttributesPlugin
{
    /**
     * @param AttributePositionRepositoryInterface $repository
     */
    public function __construct(
        private readonly AttributePositionRepositoryInterface $repository
    ) { }

    /**
     * @param Attributes $subject
     * @param array $result
     * @return array
     */
    public function afterGetAdditionalData(
        Attributes $subject,
        array $result
    ): array {
        if (!$result) {
            return $result;
        }

        $positions = [];

        foreach ($result as $attributeCode => $attributeData) {
            try {
                $position = $this->repository
                    ->getByAttributeAndStore((string) $attributeCode, 0)
                    ->getSortOrder();

                $positions[$attributeCode] = (int) $position;
            } catch (\Exception $e) {
                $positions[$attributeCode] = 999999;
            }
        }

        uksort($result, static function (string $a, string $b) use ($positions): int {
            return ($positions[$a] ?? 999999) <=> ($positions[$b] ?? 999999);
        });

        return $result;
    }
}
