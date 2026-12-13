<?php
declare(strict_types=1);

namespace HEX\HidePasswordExpiryNotice\Observer;

use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Message\ManagerInterface;
use Magento\User\Model\User;

final class HidePasswordExpiryNotice implements ObserverInterface
{
    public function __construct(
        private readonly ManagerInterface $messageManager
    ) {
    }

    public function execute(Observer $observer): void
    {
        // Visual-only: remove the sticky admin notice "It's time to change your password."
        // without changing the underlying password policy/logic.
        $messages = $this->messageManager->getMessages();
        $messages->deleteMessageByIdentifier(User::MESSAGE_ID_PASSWORD_EXPIRED);
    }
}
