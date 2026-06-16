<?php

declare(strict_types=1);

namespace Walkwizus\AttributePosition\Controller\Adminhtml\Position;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\PageFactory;
use Magento\Framework\View\Result\Page;

class Index extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'Walkwizus_AttributePosition::manage_position';

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    /**
     * @return Page
     */
    public function execute(): Page
    {
        $resultPage = $this->resultPageFactory->create();

        $resultPage->setActiveMenu('Walkwizus_AttributePosition::position');

        $resultPage->getConfig()->getTitle()->prepend(__('Attributes Position'));
        $resultPage->addBreadcrumb(__('Stores'), __('Stores'));
        $resultPage->addBreadcrumb(__('Attributes'), __('Attributes'));
        $resultPage->addBreadcrumb(__('Positioning'), __('Attributes Position'));

        return $resultPage;
    }
}
