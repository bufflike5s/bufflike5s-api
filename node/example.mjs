import { BuffLike5s } from './bufflike5s.mjs';

const key = process.env.BL5S_API_KEY;
if (!key) {
  console.error('Đặt biến môi trường BL5S_API_KEY trước khi chạy');
  process.exit(1);
}
const api = new BuffLike5s(key, process.env.BL5S_API_URL);

try {
  const b = await api.balance();
  console.log(`Số dư: ${b.balance} ${b.currency}`);

  const services = await api.services();
  console.log(`Số dịch vụ: ${services.length}`);
  for (const s of services.slice(0, 5)) {
    console.log(`  #${s.service} ${s.category} | ${s.name} | ${s.rate}đ/1000 | ${s.min}-${s.max}`);
  }

  // Đặt đơn (bỏ chú thích để chạy thật, sẽ trừ tiền):
  // const order = await api.add({ service: 12, link: 'https://www.facebook.com/xxx/posts/123', quantity: 100 });
  // console.log('Mã đơn:', order.order);

  // Trạng thái đơn:
  // console.log(await api.status([123, 124]));
} catch (e) {
  console.error('Lỗi:', e.message);
}
