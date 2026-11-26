import os
import sys

from bufflike5s import BuffLike5s, BuffLike5sError

key = os.environ.get("BL5S_API_KEY")
if not key:
    sys.exit("Đặt biến môi trường BL5S_API_KEY trước khi chạy")
api = BuffLike5s(key, os.environ.get("BL5S_API_URL", "https://api.bufflike5s.vn/api/v2"))

try:
    b = api.balance()
    print(f"Số dư: {b['balance']} {b['currency']}")

    services = api.services()
    print(f"Số dịch vụ: {len(services)}")
    for s in services[:5]:
        print(f"  #{s['service']} {s['category']} | {s['name']} | {s['rate']}đ/1000 | {s['min']}-{s['max']}")

    # Đặt đơn (bỏ chú thích để chạy thật, sẽ trừ tiền):
    # order = api.add(12, "https://www.facebook.com/xxx/posts/123", 100)
    # print("Mã đơn:", order["order"])

    # Trạng thái đơn:
    # print(api.status([123, 124]))
except BuffLike5sError as e:
    print("Lỗi:", e)
