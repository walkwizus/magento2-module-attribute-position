<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Api;

use Walkwizus\AttributePosition\Api\Data\AttributePositionInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;

interface AttributePositionRepositoryInterface
{
    /**
     * @param AttributePositionInterface $attributePosition
     * @return AttributePositionInterface
     * @throws LocalizedException
     */
    public function save(AttributePositionInterface $attributePosition): AttributePositionInterface;

    /**
     * @param int $entityId
     * @return AttributePositionInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $entityId): AttributePositionInterface;

    /**
     * @param string $attributeCode
     * @param int $storeId
     * @return AttributePositionInterface
     * @throws NoSuchEntityException
     */
    public function getByAttributeAndStore(string $attributeCode, int $storeId): AttributePositionInterface;

    /**
     * @param AttributePositionInterface $attributePosition
     * @return bool
     * @throws LocalizedException
     */
    public function delete(AttributePositionInterface $attributePosition): bool;

    /**
     * @param int $storeId
     * @return array
     * @throws NoSuchEntityException
     */
    public function getSortOrdersByStore(int $storeId): array;
}
