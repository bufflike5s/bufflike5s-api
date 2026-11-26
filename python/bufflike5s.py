"""Client API đại lý BuffLike5s.vn (chuẩn SMM Panel API v2), chỉ dùng thư viện chuẩn.

Tài liệu: https://bufflike5s.vn/document-api
"""
import json
import secrets
import urllib.error
import urllib.parse
import urllib.request


class BuffLike5sError(Exception):
    pass


class BuffLike5s:
    def __init__(self, api_key, api_url="https://api.bufflike5s.vn/api/v2"):
        if not api_key:
            raise BuffLike5sError("Thiếu API key")
        self.api_key = api_key
        self.api_url = api_url

    def balance(self):
        """Số dư ví: {'balance': '100000', 'currency': 'VND'}"""
        return self._call("balance")

    def services(self):
        """Danh sách dịch vụ với giá theo cấp thành viên của bạn"""
        return self._call("services")

    def add(self, service, link, quantity=None, extra=None, request_id=None):
        """Đặt đơn. Gửi lại cùng request_id khi mất mạng sẽ không tạo đơn 2 lần."""
        params = {"service": service, "link": link, **(extra or {})}
        if quantity is not None:
            params["quantity"] = quantity
        params["request_id"] = request_id or secrets.token_hex(12)
        return self._call("add", params)

    def status(self, order_ids):
        """Trạng thái nhiều đơn (tối đa 100 mã)"""
        return self._call("status", {"orders": ",".join(map(str, order_ids))})

    def refill(self, order_id):
        return self._call("refill", {"order": order_id})

    def cancel(self, order_ids):
        return self._call("cancel", {"orders": ",".join(map(str, order_ids))})

    def _call(self, action, params=None):
        body = urllib.parse.urlencode({"key": self.api_key, "action": action, **(params or {})}).encode()
        req = urllib.request.Request(
            self.api_url,
            data=body,
            headers={"User-Agent": "BuffLike5s-Python-Example/1.0"},
        )
        try:
            with urllib.request.urlopen(req, timeout=30) as res:
                raw = res.read()
        except urllib.error.HTTPError as e:  # 429 khi vượt giới hạn
            raw = e.read()
        except urllib.error.URLError as e:
            raise BuffLike5sError(f"Không kết nối được API: {e.reason}") from e
        try:
            data = json.loads(raw)
        except ValueError as e:
            raise BuffLike5sError("Phản hồi không hợp lệ") from e
        # Lỗi trả HTTP 200 kèm field "error"
        if isinstance(data, dict) and data.get("error"):
            code = data.get("code")
            raise BuffLike5sError(f"{data['error']} ({code})" if code else data["error"])
        return data
