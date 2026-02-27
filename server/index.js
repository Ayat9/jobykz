import express from 'express';
import cors from 'cors';
import {
  settings,
  products,
  categories,
  getCategoriesWithCount,
  getProductBySlug,
  getCatalog,
  createOrder,
} from './data.js';

const app = express();
const PORT = process.env.PORT || 3001;

app.use(cors({ origin: true }));
app.use(express.json());

const carts = new Map();

function getCart(sessionId) {
  if (!carts.has(sessionId)) carts.set(sessionId, {});
  return carts.get(sessionId);
}

function boxVolume(p) {
  if (!p.box_length_cm || !p.box_width_cm || !p.box_height_cm) return 0;
  return (p.box_length_cm * p.box_width_cm * p.box_height_cm) / 1_000_000;
}

function cartPayload(cart) {
  const items = [];
  let totalBoxes = 0, totalUnits = 0, totalWeight = 0, totalVolume = 0, subtotal = 0;
  for (const [pid, boxes] of Object.entries(cart)) {
    if (boxes < 1) continue;
    const product = products.find(p => p.id === Number(pid));
    if (!product || !product.is_active) continue;
    const vol = boxVolume(product);
    const totalU = product.units_per_box * boxes;
    const totalW = (product.box_weight_kg || 0) * boxes;
    const totalV = vol * boxes;
    const lineTotal = product.price_per_box * boxes;
    items.push({
      product_id: product.id,
      product: { id: product.id, name: product.name, slug: product.slug, price_per_box: product.price_per_box, units_per_box: product.units_per_box },
      boxes,
      total_units: totalU,
      total_weight_kg: totalW,
      total_volume_m3: totalV,
      line_total: lineTotal,
    });
    totalBoxes += boxes;
    totalUnits += totalU;
    totalWeight += totalW;
    totalVolume += totalV;
    subtotal += lineTotal;
  }
  return {
    items,
    totals: {
      total_boxes: totalBoxes,
      total_units: totalUnits,
      total_weight_kg: Math.round(totalWeight * 100) / 100,
      total_weight_tonnes: Math.round((totalWeight / 1000) * 1000) / 1000,
      total_volume_m3: Math.round(totalVolume * 1e6) / 1e6,
      subtotal: Math.round(subtotal * 100) / 100,
    },
    cart_box_count: totalBoxes,
  };
}

function getSessionId(req) {
  return req.headers['x-session-id'] || req.ip || 'default';
}

app.get('/api/settings', (req, res) => res.json(settings));

app.get('/api/home', (req, res) => {
  const cats = getCategoriesWithCount();
  const featured = products.filter(p => p.is_active).slice(0, 8);
  res.json({ settings, categories: cats, featured_products: featured });
});

app.get('/api/catalog', (req, res) => {
  const list = getCatalog(req.query.category, req.query.search);
  const cats = [...categories].sort((a, b) => a.name.localeCompare(b.name));
  res.json({ products: { data: list }, categories: cats });
});

app.get('/api/products/:slug', (req, res) => {
  const product = getProductBySlug(req.params.slug);
  if (!product) return res.status(404).json({ message: 'Товар не найден' });
  res.json(product);
});

app.get('/api/cart', (req, res) => {
  const cart = getCart(getSessionId(req));
  res.json(cartPayload(cart));
});

app.post('/api/cart/add', (req, res) => {
  const { product_id, boxes } = req.body || {};
  if (!product_id || boxes == null || boxes < 1) {
    return res.status(422).json({ message: 'Нужны product_id и boxes >= 1' });
  }
  const product = products.find(p => p.id === Number(product_id));
  if (!product || !product.is_active) {
    return res.status(422).json({ message: 'Товар недоступен.' });
  }
  const cart = getCart(getSessionId(req));
  cart[product_id] = (cart[product_id] || 0) + Number(boxes);
  res.json({ message: 'Добавлено в заказ.', cart: cartPayload(cart) });
});

app.post('/api/cart/update', (req, res) => {
  const { product_id, boxes } = req.body || {};
  const cart = getCart(getSessionId(req));
  if (boxes < 1) delete cart[product_id];
  else cart[product_id] = Number(boxes);
  res.json({ message: 'Корзина обновлена.', cart: cartPayload(cart) });
});

app.post('/api/cart/remove', (req, res) => {
  const { product_id } = req.body || {};
  const cart = getCart(getSessionId(req));
  delete cart[product_id];
  res.json({ message: 'Позиция удалена.', cart: cartPayload(cart) });
});

app.post('/api/checkout', (req, res) => {
  const cart = getCart(getSessionId(req));
  const payload = cartPayload(cart);
  if (payload.items.length === 0) {
    return res.status(422).json({ message: 'Корзина пуста.' });
  }
  const { customer_name, company_name, phone, email, city, address, comment } = req.body || {};
  if (!customer_name || !phone) {
    return res.status(422).json({ message: 'Укажите ФИО и телефон.' });
  }
  const order = createOrder(
    { customer_name, company_name, phone, email, city, address, comment },
    payload.items,
    payload.totals
  );
  Object.keys(cart).forEach(k => delete cart[k]);
  res.json({ message: 'Заказ оформлен.', order_id: order.id, order_number: order.number });
});

app.listen(PORT, () => {
  console.log('Backend: http://localhost:' + PORT);
});
