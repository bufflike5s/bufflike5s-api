/**
 * Client API đại lý BuffLike5s.vn (chuẩn SMM Panel API v2), Node.js 18+ (fetch có sẵn).
 * Tài liệu: https://bufflike5s.vn/document-api
 */
import { randomBytes } from 'node:crypto';

export class BuffLike5s {
  constructor(apiKey, apiUrl = 'https://api.bufflike5s.vn/api/v2') {
    if (!apiKey) throw new Error('Thiếu API key');
    this.apiKey = apiKey;
    this.apiUrl = apiUrl;
  }

  /** Số dư ví: { balance: '100000', currency: 'VND' } */
  balance() {
    return this.#call('balance');
  }

  /** Danh sách dịch vụ với giá theo cấp thành viên của bạn */
  services() {
    return this.#call('services');
  }

  /**
   * Đặt đơn. extra: tham số riêng theo type (comments, reaction, minutes...).
   * requestId: gửi lại cùng giá trị khi mất mạng sẽ không tạo đơn 2 lần.
   */
  add({ service, link, quantity, extra = {}, requestId = randomBytes(12).toString('hex') }) {
    return this.#call('add', {
      service,
      link,
      ...(quantity != null && { quantity }),
      ...extra,
      request_id: requestId,
    });
  }

  /** Trạng thái nhiều đơn (tối đa 100 mã) */
  status(orderIds) {
    return this.#call('status', { orders: orderIds.join(',') });
  }

  refill(orderId) {
    return this.#call('refill', { order: orderId });
  }

  cancel(orderIds) {
    return this.#call('cancel', { orders: orderIds.join(',') });
  }

  async #call(action, params = {}) {
    const res = await fetch(this.apiUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'User-Agent': 'BuffLike5s-Node-Example/1.0' },
      body: JSON.stringify({ key: this.apiKey, action, ...params }),
      signal: AbortSignal.timeout(30_000),
    });
    const data = await res.json().catch(() => null);
    if (!data) throw new Error(`Phản hồi không hợp lệ (HTTP ${res.status})`);
    // Lỗi trả HTTP 200 kèm field "error" (vượt giới hạn trả HTTP 429)
    if (data.error) throw new Error(data.code ? `${data.error} (${data.code})` : data.error);
    return data;
  }
}
