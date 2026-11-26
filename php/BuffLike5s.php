<?php
/**
 * Client API đại lý BuffLike5s.vn (chuẩn SMM Panel API v2).
 * Tài liệu: https://bufflike5s.vn/document-api
 */
class BuffLike5s
{
    private string $apiUrl;
    private string $apiKey;

    public function __construct(string $apiKey, string $apiUrl = 'https://api.bufflike5s.vn/api/v2')
    {
        $this->apiKey = $apiKey;
        $this->apiUrl = $apiUrl;
    }

    /** Số dư ví: ['balance' => '100000', 'currency' => 'VND'] */
    public function balance(): array
    {
        return $this->call('balance');
    }

    /** Danh sách dịch vụ với giá theo cấp thành viên của bạn */
    public function services(): array
    {
        return $this->call('services');
    }

    /**
     * Đặt đơn. $extra: tham số riêng theo type (comments, reaction, minutes...).
     * $requestId: gửi lại cùng giá trị khi mất mạng sẽ không tạo đơn 2 lần.
     */
    public function add(int $service, string $link, ?int $quantity, array $extra = [], ?string $requestId = null): array
    {
        $params = ['service' => $service, 'link' => $link] + $extra;
        if ($quantity !== null) {
            $params['quantity'] = $quantity;
        }
        $params['request_id'] = $requestId ?? bin2hex(random_bytes(12));
        return $this->call('add', $params);
    }

    /** Trạng thái nhiều đơn (tối đa 100 mã) */
    public function status(array $orderIds): array
    {
        return $this->call('status', ['orders' => implode(',', $orderIds)]);
    }

    public function refill(int $orderId): array
    {
        return $this->call('refill', ['order' => $orderId]);
    }

    public function cancel(array $orderIds): array
    {
        return $this->call('cancel', ['orders' => implode(',', $orderIds)]);
    }

    private function call(string $action, array $params = []): array
    {
        $ch = curl_init($this->apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['key' => $this->apiKey, 'action' => $action] + $params),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => 'BuffLike5s-PHP-Example/1.0',
        ]);
        $body = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($body === false) {
            throw new RuntimeException("Không kết nối được API: $err");
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new RuntimeException("Phản hồi không hợp lệ (HTTP $http)");
        }
        // Lỗi trả HTTP 200 kèm field "error" (vượt giới hạn trả HTTP 429)
        if (isset($data['error'])) {
            throw new RuntimeException($data['error'] . (isset($data['code']) ? " ({$data['code']})" : ''));
        }
        return $data;
    }
}
