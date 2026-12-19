<?php

declare(strict_types=1);

namespace Card2K\Model;

/**
 * Một đơn đặt qua kết nối này.
 *
 * Sinh từ resources/openapi.json (`Order`) bằng bin/generate-models.php.
 *
 * @property-read string $code
 * @property-read string|null $reference Idempotency-Key lúc đặt
 * @property-read string $status Tính theo dòng: mọi dòng `completed` → `completed` (kể cả dòng giao thiếu có `refunded_amount`); mọi dòng `refunded` → `refunded`; có cả hai → `partial`; còn dòng chưa xong → `processing` / `pending`. Muốn biết có tiền hoàn, đọc `refunded_amount`.
 * @property-read array{id: int, name: string, type: string}|null $product
 * @property-read array{id: int|null, name: string}|null $package Gói của đơn một gói; `null` khi đơn có nhiều gói (xem `packages`).
 * @property-read list<array{id: int|null, name: string, quantity: int, total: int}> $packages Các gói trong đơn, theo thứ tự dòng: số lượng và tổng đã trả của từng gói (sau mã giảm giá).
 * @property-read int $quantity Tổng số dòng (đơn vị) của đơn, cộng mọi gói.
 * @property-read int|null $unit_price Đơn giá đã trả của đơn một gói; `null` khi đơn có nhiều gói (xem `items[].price`).
 * @property-read int|null $list_price Đơn giá trước giảm của đơn một gói; `null` khi đơn có nhiều gói (xem `items[].list_price`).
 * @property-read int $total
 * @property-read int $refunded_amount Tổng tiền đã hoàn vào ví: dòng hoàn cả + phần hoàn của dòng xong thiếu. Bằng tổng `items[].refunded_amount`.
 * @property-read array{code: string, discount: int}|null $voucher
 * @property-read list<array{id: int|null, label: string, value: string}> $fields
 * @property-read list<OrderItem> $items Mỗi đơn vị một dòng, thứ tự cố định theo `id` tăng dần (thứ tự tạo; đơn nhiều gói theo thứ tự gói trong `items` lúc đặt).
 * @property-read list<Card> $cards
 * @property-read list<array{username: string, password: string, note: string|null}> $accounts Logins delivered (products with `delivery_format` "account"); empty otherwise.
 * @property-read string|null $note
 * @property-read string|null $delivery
 * @property-read string $created_at
 * @property-read string $updated_at
 * @property-read string|null $completed_at
 */
final class Order extends Model
{
    protected const NESTED = [
        'items' => [OrderItem::class],
        'cards' => [Card::class],
    ];
}
