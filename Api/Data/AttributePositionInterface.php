<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Api\Data;

interface AttributePositionInterface
{
    public const ENTITY_ID = 'entity_id';
    public const ATTRIBUTE_CODE = 'attribute_code';
    public const STORE_ID = 'store_id';
    public const SORT_ORDER = 'sort_order';

    /**
     * @return int|null
     */
    public function getEntityId(): ?int;

    /**
     * @param int $entityId
     * @return AttributePositionInterface
     */
    public function setEntityId(int $entityId): AttributePositionInterface;

    /**
     * @return string
     */
    public function getAttributeCode(): string;

    /**
     * @param string $attributeCode
     * @return AttributePositionInterface
     */
    public function setAttributeCode(string $attributeCode): AttributePositionInterface;

    /**
     * @return int
     */
    public function getStoreId(): int;

    /**
     * @param int $storeId
     * @return AttributePositionInterface
     */
    public function setStoreId(int $storeId): AttributePositionInterface;

    /**
     * @return int
     */
    public function getSortOrder(): int;

    /**
     * @param int $sortOrder
     * @return AttributePositionInterface
     */
    public function setSortOrder(int $sortOrder): AttributePositionInterface;
}
