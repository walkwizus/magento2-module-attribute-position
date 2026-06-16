<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Controller\Adminhtml\Position;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Exception\NoSuchEntityException;
use Walkwizus\AttributePosition\Api\AttributePositionRepositoryInterface;
use Walkwizus\AttributePosition\Api\Data\AttributePositionInterfaceFactory;

class Save extends Action
{
    public const ADMIN_RESOURCE = 'Walkwizus_AttributePosition::manage_position';

    /**
     * @param Context $context
     * @param AttributePositionRepositoryInterface $repository
     * @param AttributePositionInterfaceFactory $modelFactory
     */
    public function __construct(
        Context $context,
        private readonly AttributePositionRepositoryInterface $repository,
        private readonly AttributePositionInterfaceFactory $modelFactory
    ) {
        parent::__construct($context);
    }

    /**
     * @return Redirect
     */
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        $positionsData = $data['positions'] ?? [];

        if (!empty($positionsData) && is_array($positionsData)) {
            try {
                usort($positionsData, static function (array $a, array $b): int {
                    return ((int)($a['position'] ?? 0)) <=> ((int)($b['position'] ?? 0));
                });

                $index = 1;

                foreach ($positionsData as $rowData) {
                    $code = $rowData['attribute_code'] ?? null;

                    if (!$code) {
                        continue;
                    }

                    try {
                        $model = $this->repository->getByAttributeAndStore($code, 0);
                    } catch (NoSuchEntityException $e) {
                        $model = $this->modelFactory->create();
                        $model->setAttributeCode($code);
                        $model->setStoreId(0);
                    }

                    $model->setSortOrder($index * 10);
                    $this->repository->save($model);

                    $index++;
                }

                $this->messageManager->addSuccessMessage(__('Attribute positions have been saved.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage(__('Something went wrong while saving the attribute positions: %1', $e->getMessage()));
            }
        }

        return $resultRedirect->setPath('attribute_position/position/index');
    }
}
