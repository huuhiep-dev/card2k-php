<?php

declare(strict_types=1);

namespace Card2K\Laravel\Events;

use Card2K\Model\Event;
use Card2K\Model\Order;

/**
 * Webhook `order.action_required` (Robux Topup): Roblox hỏi khách xác minh đăng nhập. Dòng cần trả
 * lời có `roblox_login`; hỏi khách rồi gọi `$card2k->orders->answerRobloxLogin()`.
 */
final class OrderActionRequired
{
    public function __construct(
        public readonly Order $order,
        public readonly Event $event,
    ) {
    }
}
