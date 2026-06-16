<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Ui\DataProvider\Attribute;

use Magento\Catalog\Model\ResourceModel\Product\Attribute\CollectionFactory;
use Magento\Framework\Api\Filter;
use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;

class FormDataProvider extends AbstractDataProvider
{
    /**
     * @var array|null
     */
    private ?array $loadedData = null;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param RequestInterface $request
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly RequestInterface $request,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);

        $this->collection = $collectionFactory->create();

        $this->collection->addFieldToFilter('additional_table.is_visible_on_front', 1);

        $this->collection->getSelect()->joinLeft(
            ['custom_pos' => $this->collection->getTable('walkwizus_attribute_position')],
            'main_table.attribute_code = custom_pos.attribute_code AND custom_pos.store_id = 0',
            ['custom_position' => 'IFNULL(custom_pos.sort_order, 999999)']
        );

        $this->collection->getSelect()->order('custom_position ASC');
        $this->collection->getSelect()->order('main_table.attribute_id ASC');
    }

    /**
     * @param Filter $filter
     * @return void
     */
    public function addFilter(Filter $filter): void
    {
        return;
    }

    /**
     * @return array|array[]
     */
    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        $items = [];
        $i = 0;

        foreach ($this->collection as $attribute) {
            $currentPosition = (int) $attribute->getData('custom_position');

            $finalPosition = ($currentPosition === 999999)
                ? ($i * 10)
                : $currentPosition;

            $items[$i] = [
                'entity_id' => (int) $attribute->getId(),
                'attribute_code' => (string) $attribute->getAttributeCode(),
                'frontend_label' => (string) ($attribute->getFrontendLabel() ?: $attribute->getAttributeCode()),
                'position' => $finalPosition,
                'sort_order' => $finalPosition,
            ];

            $i++;
        }

        $requestId = $this->request->getParam($this->requestFieldName);

        $data = [
            'positions' => $items,
        ];

        $this->loadedData = [$requestId => $data];

        return $this->loadedData;
    }
}
