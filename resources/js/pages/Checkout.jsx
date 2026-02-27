import { Link, useNavigate } from 'react-router-dom';
import { useState } from 'react';
import { useCart } from '../context/CartContext';

const ORDERS_KEY = 'jobykz_orders';

function getOrders() {
  try {
    const s = localStorage.getItem(ORDERS_KEY);
    return s ? JSON.parse(s) : [];
  } catch (_) {
    return [];
  }
}

function saveOrders(orders) {
  try {
    localStorage.setItem(ORDERS_KEY, JSON.stringify(orders));
  } catch (_) {}
}

export default function Checkout() {
  const navigate = useNavigate();
  const { items, totals, clear } = useCart();
  const [loading, setLoading] = useState(false);

  const handleSubmit = (e) => {
    e.preventDefault();
    if (items.length === 0) return;
    setLoading(true);
    const form = e.target;
    const orderNumber = 'ORD-' + Date.now();
    const order = {
      number: orderNumber,
      customer_name: form.customer_name.value,
      company_name: form.company_name.value || null,
      phone: form.phone.value,
      email: form.email.value || null,
      city: form.city.value || null,
      address: form.address.value || null,
      comment: form.comment.value || null,
      items,
      totals,
      created_at: new Date().toISOString(),
    };
    try {
      const orders = getOrders();
      orders.unshift(order);
      saveOrders(orders);
    } catch (_) {}
    clear();
    navigate(`/order/success?number=${encodeURIComponent(orderNumber)}`);
  };

  if (items.length === 0) {
    return (
      <>
        <h1 className="text-3xl font-bold mb-6">Оформление заказа</h1>
        <p className="text-gray-500">Корзина пуста.</p>
        <Link to="/cart" className="inline-block mt-4 text-blue-600 hover:underline">В корзину</Link>
      </>
    );
  }

  return (
    <>
      <h1 className="text-3xl font-bold mb-6">Оформление заказа</h1>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label htmlFor="customer_name" className="block font-medium text-gray-700 mb-1">ФИО *</label>
              <input type="text" name="customer_name" id="customer_name" required className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="company_name" className="block font-medium text-gray-700 mb-1">Компания</label>
              <input type="text" name="company_name" id="company_name" className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="phone" className="block font-medium text-gray-700 mb-1">Телефон *</label>
              <input type="text" name="phone" id="phone" required className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="email" className="block font-medium text-gray-700 mb-1">Email</label>
              <input type="email" name="email" id="email" className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="city" className="block font-medium text-gray-700 mb-1">Город</label>
              <input type="text" name="city" id="city" className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="address" className="block font-medium text-gray-700 mb-1">Адрес</label>
              <textarea name="address" id="address" rows={2} className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <div>
              <label htmlFor="comment" className="block font-medium text-gray-700 mb-1">Комментарий</label>
              <textarea name="comment" id="comment" rows={3} className="w-full border border-gray-300 rounded px-3 py-2" />
            </div>
            <button type="submit" disabled={loading} className="w-full bg-gray-900 text-white py-3 rounded-lg hover:bg-gray-800 disabled:opacity-50">
              {loading ? 'Отправка...' : 'Подтвердить заказ'}
            </button>
          </form>
        </div>
        <div>
          <div className="p-6 bg-gray-100 rounded-lg">
            <h2 className="font-semibold mb-4">Состав заказа</h2>
            <ul className="space-y-2 mb-4">
              {items.map((item) => (
                <li key={item.product_id}>{item.product.name} — {item.boxes} кор. ({item.total_units} шт) — {Number(item.line_total).toLocaleString('ru-KZ')} ₸</li>
              ))}
            </ul>
            <p className="border-t pt-2">Коробок: <strong>{totals.total_boxes}</strong>, штук: <strong>{totals.total_units}</strong></p>
            <p>Вес: <strong>{totals.total_weight_kg} кг</strong>, объём: <strong>{totals.total_volume_m3} м³</strong></p>
            <p className="text-lg font-semibold mt-2">Итого: {Number(totals.subtotal).toLocaleString('ru-KZ')} ₸</p>
          </div>
        </div>
      </div>
    </>
  );
}
