<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class AttributePosition extends AbstractDb
{
    /**
     * @return void
     */
    protected function _construct(): void
    {
        $this->_init('walkwizus_attribute_position', 'entity_id');
    }
}
