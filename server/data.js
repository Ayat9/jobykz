export const settings = {
  company_name: 'ООО «Пример»',
  address: 'г. Алматы, ул. Примерная, 1',
  phone: '+7 (777) 123-45-67',
  email: 'info@example.kz',
  instagram_url: 'https://instagram.com/example',
  tiktok_url: null,
  whatsapp_url: 'https://wa.me/77771234567',
  map_iframe: null,
};

export const categories = [
  { id: 1, name: 'Трубы', slug: 'truby' },
  { id: 2, name: 'Фитинги', slug: 'fitingi' },
  { id: 3, name: 'Крепеж', slug: 'krepezh' },
];

export const products = [
  { id: 1, category_id: 1, name: 'Труба ПНД 32 мм', slug: 'truba-pnd-32', sku: 'TP-32', description: 'Труба полиэтиленовая 32 мм.', price_per_box: 15000, units_per_box: 50, box_length_cm: 100, box_width_cm: 40, box_height_cm: 40, box_weight_kg: 12.5, images: [], is_active: true },
  { id: 2, category_id: 1, name: 'Труба ПНД 50 мм', slug: 'truba-pnd-50', sku: 'TP-50', description: 'Труба полиэтиленовая 50 мм.', price_per_box: 28000, units_per_box: 30, box_length_cm: 120, box_width_cm: 50, box_height_cm: 50, box_weight_kg: 18, images: [], is_active: true },
  { id: 3, category_id: 2, name: 'Муфта 32', slug: 'mufta-32', sku: 'MF-32', description: 'Муфта соединительная 32 мм.', price_per_box: 8500, units_per_box: 100, box_length_cm: 30, box_width_cm: 25, box_height_cm: 20, box_weight_kg: 5, images: [], is_active: true },
  { id: 4, category_id: 2, name: 'Угол 32', slug: 'ugol-32', sku: 'UG-32', description: 'Угол 90° 32 мм.', price_per_box: 7200, units_per_box: 80, box_length_cm: 28, box_width_cm: 28, box_height_cm: 15, box_weight_kg: 4, images: [], is_active: true },
  { id: 5, category_id: 3, name: 'Хомут 32', slug: 'homut-32', sku: 'XM-32', description: 'Хомут крепежный для трубы 32 мм.', price_per_box: 4500, units_per_box: 200, box_length_cm: 40, box_width_cm: 30, box_height_cm: 10, box_weight_kg: 3, images: [], is_active: true },
];

const orders = [];
let orderIdCounter = 1;

export function getCategoriesWithCount() {
  return categories.map(c => ({
    ...c,
    products_count: products.filter(p => p.category_id === c.id).length,
  }));
}

export function getProductBySlug(slug) {
  const p = products.find(x => x.slug === slug && x.is_active);
  if (!p) return null;
  const boxVolume = (p.box_length_cm && p.box_width_cm && p.box_height_cm)
    ? (p.box_length_cm * p.box_width_cm * p.box_height_cm) / 1_000_000
    : 0;
  return { ...p, box_volume_m3: boxVolume };
}

export function getCatalog(categorySlug, search) {
  let list = products.filter(p => p.is_active);
  if (categorySlug) list = list.filter(p => categories.find(c => c.slug === categorySlug)?.id === p.category_id);
  if (search) {
    const s = search.toLowerCase();
    list = list.filter(p => (p.name && p.name.toLowerCase().includes(s)) || (p.sku && p.sku.toLowerCase().includes(s)));
  }
  return list.sort((a, b) => a.name.localeCompare(b.name));
}

export function createOrder(customer, items, totals) {
  const number = 'ORD-' + Date.now();
  const order = { id: orderIdCounter++, number, ...customer, ...totals, status: 'new', created_at: new Date().toISOString(), items };
  orders.push(order);
  return order;
}

export function getOrders() {
  return orders;
}
