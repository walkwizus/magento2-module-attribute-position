<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Model;

use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use Walkwizus\AttributePosition\Api\AttributePositionRepositoryInterface;
use Walkwizus\AttributePosition\Api\Data\AttributePositionInterface;
use Walkwizus\AttributePosition\Model\ResourceModel\AttributePosition as ResourceModel;
use Walkwizus\AttributePosition\Model\ResourceModel\AttributePosition\CollectionFactory;

class AttributePositionRepository implements AttributePositionRepositoryInterface
{
    /**
     * @var array
     */
    private array $instances = [];

    /**
     * @var array
     */
    private array $cachedSortOrders = [];

    /**
     * @param ResourceModel $resource
     * @param AttributePositionFactory $modelFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        private readonly ResourceModel $resource,
        private readonly AttributePositionFactory $modelFactory,
        private readonly CollectionFactory $collectionFactory
    ) { }

    /**
     * @inheritdoc
     */
    public function save(AttributePositionInterface $attributePosition): AttributePositionInterface
    {
        try {
            $this->resource->save($attributePosition);

            $cacheKey = $attributePosition->getAttributeCode() . '_' . $attributePosition->getStoreId();
            unset($this->instances[$attributePosition->getEntityId()], $this->instances[$cacheKey]);
            unset($this->cachedSortOrders[$attributePosition->getStoreId()]);

        } catch (\Exception $exception) {
            throw new CouldNotSaveException(
                __('Could not save the attribute position: %1', $exception->getMessage()),
                $exception
            );
        }
        return $attributePosition;
    }

    /**
     * @inheritdoc
     */
    public function getById(int $entityId): AttributePositionInterface
    {
        if (!isset($this->instances[$entityId])) {
            /** @var AttributePositionInterface $attributePosition */
            $attributePosition = $this->modelFactory->create();
            $this->resource->load($attributePosition, $entityId);
            if (!$attributePosition->getEntityId()) {
                throw new NoSuchEntityException(__('The attribute position with ID "%1" doesn\'t exist.', $entityId));
            }
            $this->instances[$entityId] = $attributePosition;
        }

        return $this->instances[$entityId];
    }

    /**
     * @inheritdoc
     */
    public function getByAttributeAndStore(string $attributeCode, int $storeId): AttributePositionInterface
    {
        $cacheKey = $attributeCode . '_' . $storeId;
        if (!isset($this->instances[$cacheKey])) {
            $collection = $this->collectionFactory->create();
            $collection->addFieldToFilter(AttributePositionInterface::ATTRIBUTE_CODE, $attributeCode)
                ->addFieldToFilter(AttributePositionInterface::STORE_ID, $storeId)
                ->setPageSize(1);

            $attributePosition = $collection->getFirstItem();
            if (!$attributePosition->getId()) {
                throw new NoSuchEntityException(
                    __('No position configuration found for attribute "%1" in store ID %2.', $attributeCode, $storeId)
                );
            }
            $this->instances[$cacheKey] = $attributePosition;
        }
        return $this->instances[$cacheKey];
    }

    /**
     * @inheritdoc
     */
    public function delete(AttributePositionInterface $attributePosition): bool
    {
        try {
            $entityId = $attributePosition->getEntityId();
            $this->resource->delete($attributePosition);

            $cacheKey = $attributePosition->getAttributeCode() . '_' . $attributePosition->getStoreId();
            unset($this->instances[$entityId], $this->instances[$cacheKey]);
            unset($this->cachedSortOrders[$attributePosition->getStoreId()]);

        } catch (\Exception $exception) {
            throw new CouldNotDeleteException(
                __('Could not delete the attribute position: %1', $exception->getMessage()),
                $exception
            );
        }
        return true;
    }

    /**
     * @inheritdoc
     */
    public function getSortOrdersByStore(int $storeId): array
    {
        if (!isset($this->cachedSortOrders[$storeId])) {
            $connection = $this->resource->getConnection();
            $select = $connection->select()
                ->from(
                    $this->resource->getMainTable(),
                    [AttributePositionInterface::ATTRIBUTE_CODE, AttributePositionInterface::SORT_ORDER]
                )
                ->where(AttributePositionInterface::STORE_ID . ' = ?', $storeId);

            $this->cachedSortOrders[$storeId] = $connection->fetchPairs($select);
        }

        return $this->cachedSortOrders[$storeId];
    }
}
