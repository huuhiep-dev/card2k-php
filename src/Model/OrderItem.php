<?php

declare(strict_types=1);

namespace Card2K\Model;

/**
 * Một dòng của đơn; `id` dùng để bảo hành và đổi phí ưu tiên Sò.
 *
 * Sinh từ resources/openapi.json (`OrderItem`) bằng bin/generate-models.php.
 *
 * @property-read int $id
 * @property-read array{id: int|null, name: string} $package
 * @property-read int $price Số đã trả cho dòng này (sau mã giảm giá, gồm phí ưu tiên Sò)
 * @property-read int $list_price Giá dòng trước mã giảm giá
 * @property-read string $status
 * @property-read int $refunded_amount Tiền đã hoàn cho dòng (cộng vào ví cùng lúc dòng đổi trạng thái): cả `price` khi `refunded`; một phần khi dòng `completed` nhưng giao thiếu (lý do ở `note`; Sò hàng chờ đóng khi chưa đủ: bằng `queue.refunded`; Robux chỉ nạp được một phần); 0 khi không hoàn.
 * @property-read string|null $note
 * @property-read list<Card> $cards
 * @property-read list<array{username: string, password: string, note: string|null}> $accounts Logins delivered (products with `delivery_format` "account"); empty otherwise.
 * @property-read array{account: string, so_target: int, so_received: int, priority_percent: int, priority_fee: int, status: string, message: string|null, position: int|null, refunded: int}|null $queue
 * @property-read array{days: int, ends_at: string|null, lifetime: bool, active: bool}|null $warranty
 * @property-read array{step: string, actions: list<string>, prompt: array<string, mixed>, expires_at: string|null}|null $roblox_login
 */
final class OrderItem extends Model
{
    protected const NESTED = [
        'cards' => [Card::class],
    ];
}
