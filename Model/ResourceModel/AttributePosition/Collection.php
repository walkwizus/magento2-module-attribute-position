<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Model\ResourceModel\AttributePosition;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Walkwizus\AttributePosition\Model\AttributePosition as Model;
use Walkwizus\AttributePosition\Model\ResourceModel\AttributePosition as ResourceModel;

class Collection extends AbstractCollection
{
    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init(Model::class, ResourceModel::class);
    }
}
