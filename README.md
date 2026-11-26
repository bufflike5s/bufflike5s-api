# BuffLike5s.vn API – mẫu code cho đại lý

Mẫu code kết nối **API đại lý của [BuffLike5s.vn](https://bufflike5s.vn)** – dịch vụ tăng like, follow, view cho Facebook, TikTok, Instagram, YouTube.
API theo chuẩn **SMM Panel API v2**, nên dùng được ngay với hầu hết panel và tool SMM có sẵn.

📄 Tài liệu đầy đủ: **https://bufflike5s.vn/document-api**

## Bắt đầu nhanh

1. Đăng ký tài khoản tại https://bufflike5s.vn và nạp tiền (QR ngân hàng, cộng tự động).
2. Vào **Tài khoản › API cho đại lý** (https://bufflike5s.vn/account/api), tạo key (dạng `bl5_...`). Key chỉ hiện 1 lần, hãy lưu lại.
3. Đặt key vào biến môi trường, **không ghi key vào code**:

```bash
export BL5S_API_KEY="bl5_xxx"
```

4. Chạy ví dụ:

```bash
php php/example.php          # PHP 7.4+ (cần extension curl)
node node/example.mjs        # Node.js 18+
python3 python/example.py    # Python 3.8+
```

Ví dụ chỉ đọc số dư, danh sách dịch vụ và trạng thái đơn. Đoạn đặt đơn được để trong chú thích để bạn không vô tình trừ tiền.

## Thông tin API

| Mục | Giá trị |
| --- | --- |
| URL | `POST https://api.bufflike5s.vn/api/v2` |
| Body | `application/x-www-form-urlencoded` hoặc JSON |
| Xác thực | field `key` trong body (hoặc header `X-Api-Key`) |
| Tiền tệ | VND; `rate` là giá cho 1.000 đơn vị theo cấp thành viên của bạn |
| Giới hạn | 300 request/phút mỗi key (vượt trả HTTP 429) |
| Lỗi | HTTP 200 kèm `{"error": "...", "code": "..."}` |

## Các action

| action | Tham số | Kết quả |
| --- | --- | --- |
| `balance` | – | `{"balance": "100000", "currency": "VND"}` |
| `services` | – | Danh sách dịch vụ: `service`, `name`, `type`, `category`, `rate`, `min`, `max`, `refill`, `cancel` |
| `add` | `service`, `link`, `quantity` (+ tham số theo `type`), `request_id` | `{"order": 123}` |
| `status` | `order` hoặc `orders` (tối đa 100, cách nhau dấu phẩy) | `charge`, `start_count`, `status`, `remains`, `currency` |
| `refill` | `order` | `{"refill": 5}` |
| `cancel` | `orders` | `[{"order": 1, "cancel": 1}]` |
| `add_vip` / `status_vip` | xem tài liệu | Gói VIP theo ngày/tháng |

Trạng thái đơn: `Pending`, `Processing`, `In progress`, `Completed`, `Partial`, `Canceled`.
`charge` là số tiền thực trừ sau khi đã hoàn phần chưa chạy.

## Lưu ý khi tích hợp

- **Luôn gửi `request_id`** (8–64 ký tự `A-Z a-z 0-9 _ -`) cho mỗi đơn. Gửi lại cùng `request_id` khi mất mạng sẽ trả về đơn cũ, **không tạo và trừ tiền 2 lần**. Các mẫu code đều tự sinh `request_id`.
- **Kiểm tra field `error`** trong mọi phản hồi, vì lỗi vẫn trả HTTP 200.
- **Hỏi trạng thái theo lô**: gửi tối đa 100 mã đơn mỗi lần với `orders`, khoảng 1–5 phút một lần là đủ.
- Một số dịch vụ có tham số riêng theo `type` (`comments`, `reaction`, `minutes`...). Xem bảng trong tài liệu.
- Một số dịch vụ kiểm duyệt link trước khi chạy (đơn ở `Pending` lâu hơn); link vi phạm chính sách bị hủy và hoàn tiền.

## Cấu trúc

```
php/BuffLike5s.php     lớp client PHP (cURL)
php/example.php        ví dụ PHP
node/bufflike5s.mjs    client Node.js (fetch, không cần thư viện ngoài)
node/example.mjs       ví dụ Node.js
python/bufflike5s.py   client Python (thư viện chuẩn, không cần pip)
python/example.py      ví dụ Python
```

## Hỗ trợ

- Website: https://bufflike5s.vn
- Tài liệu API: https://bufflike5s.vn/document-api
- Liên hệ: https://bufflike5s.vn/contact

## Giấy phép

MIT – tự do dùng, sửa, tích hợp vào sản phẩm của bạn.
