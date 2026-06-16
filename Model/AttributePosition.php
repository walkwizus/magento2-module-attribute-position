<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Model;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Walkwizus\AttributePosition\Api\Data\AttributePositionInterface;
use Walkwizus\AttributePosition\Model\ResourceModel\AttributePosition as ResourceModel;

class AttributePosition extends AbstractModel implements AttributePositionInterface
{
    /**
     * @throws LocalizedException
     */
    protected function _construct()
    {
        $this->_init(ResourceModel::class);
    }

    /**
     * @inheritdoc
     */
    public function getEntityId(): ?int
    {
        $entityId = $this->getData(self::ENTITY_ID);
        return $entityId !== null ? (int)$entityId : null;
    }

    /**
     * @inheritdoc
     */
    public function setEntityId($entityId): AttributePositionInterface
    {
        return $this->setData(self::ENTITY_ID, $entityId);
    }

    /**
     * @inheritdoc
     */
    public function getAttributeCode(): string
    {
        return (string)$this->getData(self::ATTRIBUTE_CODE);
    }

    /**
     * @inheritdoc
     */
    public function setAttributeCode(string $attributeCode): AttributePositionInterface
    {
        return $this->setData(self::ATTRIBUTE_CODE, $attributeCode);
    }

    /**
     * @inheritdoc
     */
    public function getStoreId(): int
    {
        return (int)$this->getData(self::STORE_ID);
    }

    /**
     * @inheritdoc
     */
    public function setStoreId(int $storeId): AttributePositionInterface
    {
        return $this->setData(self::STORE_ID, $storeId);
    }

    /**
     * @inheritdoc
     */
    public function getSortOrder(): int
    {
        return (int)$this->getData(self::SORT_ORDER);
    }

    /**
     * @inheritdoc
     */
    public function setSortOrder(int $sortOrder): AttributePositionInterface
    {
        return $this->setData(self::SORT_ORDER, $sortOrder);
    }
}
