<?php
require __DIR__ . '/BuffLike5s.php';

$key = getenv('BL5S_API_KEY');
if (!$key) {
    exit("Đặt biến môi trường BL5S_API_KEY trước khi chạy\n");
}
$api = new BuffLike5s($key, getenv('BL5S_API_URL') ?: 'https://api.bufflike5s.vn/api/v2');

try {
    $b = $api->balance();
    echo "Số dư: {$b['balance']} {$b['currency']}\n";

    $services = $api->services();
    echo 'Số dịch vụ: ' . count($services) . "\n";
    foreach (array_slice($services, 0, 5) as $s) {
        echo "  #{$s['service']} {$s['category']} | {$s['name']} | {$s['rate']}đ/1000 | {$s['min']}-{$s['max']}\n";
    }

    // Đặt đơn (bỏ chú thích để chạy thật, sẽ trừ tiền):
    // $order = $api->add(12, 'https://www.facebook.com/xxx/posts/123', 100);
    // echo "Mã đơn: {$order['order']}\n";

    // Trạng thái đơn:
    // print_r($api->status([123, 124]));
} catch (RuntimeException $e) {
    echo 'Lỗi: ' . $e->getMessage() . "\n";
}
