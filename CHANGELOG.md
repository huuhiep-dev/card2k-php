# Thay đổi

Theo [Semantic Versioning](https://semver.org/lang/vi/). Trước 1.0.0, bản MINOR có thể đổi cách dùng.

## [Chưa phát hành]

## 0.6.1 (2026-12-19)

- Cập nhật mô tả theo tài liệu shop (spec 3.4.1): `Order::$status` (dòng giao thiếu vẫn `completed`, đọc `refunded_amount`), `OrderItem::$refunded_amount`.
- README: Idempotency-Key được nhớ mãi theo kết nối, không phân biệt chữ hoa, chữ thường.

## 0.6.0 (2026-12-19)

- Robux Topup: `$card2k->orders->answerRobloxLogin($code, $itemId, $action, $value)` gửi câu trả lời xác minh đăng nhập Roblox của khách; model `OrderItem::$roblox_login`, `Product::$login_verification`.
- Webhook `order.action_required` (`EventType::ORDER_ACTION_REQUIRED`, `data` là `Order`) và event Laravel `OrderActionRequired`.
- `ErrorCode`: `LOGIN_NOT_WAITING`, `LOGIN_ANSWER_REFUSED`, `ROBLOX_WRONG_PASSWORDS`, `ROBLOX_ORDERS_IN_FLIGHT`.

## 0.5.0 (2026-12-19)

- Model: `Order::$refunded_amount` và `OrderItem::$refunded_amount` (tiền đã hoàn: cả dòng, hoặc một phần khi dòng xong mà giao thiếu).
- README: trạng thái của dòng và đơn (`partial`), thứ tự `items`, đọc tiền hoàn.

## 0.4.0 (2026-12-19)

- Đặt đơn **nhiều gói** của cùng một sản phẩm: `orders->create(['items' => [['package_id' => 216, 'quantity' => 2], ['package_id' => 217]], 'fields' => …])`; `vouchers->check()` cũng nhận `items`. Mã lỗi mới `ErrorCode::MIXED_PRODUCTS`.
- Model: `Order::$packages`, `OrderItem::$package`, `$price`, `$list_price`, `Account::$limits['max_packages_per_order']`; đơn nhiều gói có `$package`, `$unit_price`, `$list_price` là `null`. Cập nhật luôn `Order::$accounts`, `OrderItem::$accounts`, `Product::$delivery_format` (hàng giao dạng tài khoản) đã có trên shop.

## 0.3.1 (2026-11-26)

- **Sửa**: dự án PHP chưa có thư viện HTTP mà cài SDK theo README thì `new Card2K\Client()` báo lỗi "No PSR-18 clients found". Guzzle giờ là thư viện bắt buộc, cài kèm tự động; bỏ `php-http/discovery`. Truyền `http_client` của riêng bạn vẫn dùng được.

## 0.3.0 (2026-11-26)

- `new Card2K\Client()` không cần truyền key: SDK tự đọc biến môi trường `CARD2K_API_KEY` (`$_ENV`, `$_SERVER`, `getenv()`). Truyền key vẫn chạy như cũ và được ưu tiên.
- README: giải thích id gói / id ô bằng ví dụ thật, dữ liệu mẫu thu gọn ("Xem dữ liệu trả về") cho sản phẩm, đơn, thẻ đổi, mã nạp, webhook, lỗi.

## 0.2.1 (2026-11-26)

- **Sửa**: webhook Laravel bị chặn CSRF (HTTP 419) trên Laravel 13, vì Laravel 13 dùng middleware `PreventRequestForgery`. Route webhook giờ bỏ kiểm tra CSRF trên mọi bản Laravel 10–13.
- README một trang, có mục lục; bỏ thư mục `docs/`.

## 0.2.0 (2026-11-26)

- **Laravel**: tự nhận gói; client từ `CARD2K_API_KEY` trong `.env`; Facade `Card2K::orders()…`; `Route::card2kWebhook()` kiểm chữ ký, bỏ sự kiện trùng, phát event `OrderUpdated`, `CardExchangeUpdated`, `DepositCompleted`, `WebhookReceived`.
- Tùy chọn `logger` (PSR-3): mỗi lần gọi ghi phương thức, đường dẫn, mã HTTP, thời gian, `X-Request-Id`; không ghi key, body, mã thẻ.
- Các service gọi được cả dạng hàm: `$client->orders()` như `$client->orders`.
- README ngắn gọn (vì sao dùng SDK, bắt đầu trong 1 phút); tài liệu chi tiết chuyển vào `docs/`.
- Thêm thư viện bắt buộc `psr/log` (chuẩn PSR-3, rất nhỏ).

## 0.1.0 (2026-11-26)

Bản đầu tiên, đủ mọi endpoint của API v3 (spec 3.1.0):

- Tài khoản, sản phẩm, đặt / tra đơn (tự sang trang), đổi phí ưu tiên Sò, kiểm tra mã giảm giá.
- Đổi thẻ cào: bảng phí, gửi thẻ, tra thẻ, tìm theo `reference`.
- Ví: lịch sử giao dịch, nạp tiền, chuyển Ví đổi thẻ sang Ví mua hàng.
- Bảo hành: gửi và xem yêu cầu.
- Sự kiện webhook: đọc lại, kiểm chữ ký `X-Signature-V2` có chống gửi lại.
- Tự thử lại khi lỗi mạng / 429 / 5xx / `request_in_progress`, cùng Idempotency-Key.
- Lỗi theo `error.code`, mỗi mã HTTP một lớp exception.
- Mốc thời gian lọc (`updated_since`, `from`, `to`) truyền bằng `DateTimeInterface` được gửi dạng UTC (`…Z`), nên lọc đúng cả với shop bản trước v2.20.2 (bản đó so mốc `+07:00` lệch 7 tiếng).
