import { useState, useEffect } from 'react';

const ORDERS_KEY = 'jobykz_orders';

function getOrders() {
  try {
    const s = localStorage.getItem(ORDERS_KEY);
    return s ? JSON.parse(s) : [];
  } catch (_) {
    return [];
  }
}

export default function AdminDashboard() {
  const [orders, setOrders] = useState([]);
  const [filter, setFilter] = useState({ search: '', sort: 'date', dir: 'desc' });

  useEffect(() => {
    setOrders(getOrders());
  }, []);

  let list = [...orders];
  if (filter.search) {
    const s = filter.search.toLowerCase();
    list = list.filter(o => (o.customer_name && o.customer_name.toLowerCase().includes(s)) || (o.phone && o.phone.includes(s)) || (o.number && o.number.toLowerCase().includes(s)));
  }
  list.sort((a, b) => {
    const da = a.created_at ? new Date(a.created_at).getTime() : 0;
    const db = b.created_at ? new Date(b.created_at).getTime() : 0;
    if (filter.sort === 'date') return filter.dir === 'asc' ? da - db : db - da;
    if (filter.sort === 'sum') return filter.dir === 'asc' ? (a.totals?.subtotal || 0) - (b.totals?.subtotal || 0) : (b.totals?.subtotal || 0) - (a.totals?.subtotal || 0);
    return 0;
  });

  return (
    <div>
      <h1 className="text-2xl font-bold mb-4">Заказы</h1>
      <div className="flex flex-wrap gap-4 mb-4">
        <input
          type="text"
          placeholder="Поиск по клиенту, телефону, №"
          value={filter.search}
          onChange={(e) => setFilter(f => ({ ...f, search: e.target.value }))}
          className="border rounded px-3 py-2 w-64"
        />
        <select value={filter.sort} onChange={(e) => setFilter(f => ({ ...f, sort: e.target.value }))} className="border rounded px-3 py-2">
          <option value="date">По дате</option>
          <option value="sum">По сумме</option>
        </select>
        <button type="button" onClick={() => setFilter(f => ({ ...f, dir: f.dir === 'asc' ? 'desc' : 'asc' }))} className="border rounded px-3 py-2">
          {filter.dir === 'asc' ? '↑ По возрастанию' : '↓ По убыванию'}
        </button>
      </div>
      <div className="bg-white border border-gray-200 rounded-lg overflow-hidden">
        {list.length === 0 ? (
          <p className="p-6 text-gray-500">Заказов нет.</p>
        ) : (
          <table className="w-full text-sm">
            <thead className="bg-gray-50 border-b">
              <tr>
                <th className="text-left p-3">№</th>
                <th className="text-left p-3">Дата</th>
                <th className="text-left p-3">Клиент</th>
                <th className="text-left p-3">Телефон</th>
                <th className="text-left p-3">Коробок</th>
                <th className="text-left p-3">Сумма</th>
              </tr>
            </thead>
            <tbody>
              {list.map((order) => (
                <tr key={order.number} className="border-b border-gray-100 hover:bg-gray-50">
                  <td className="p-3 font-medium">{order.number}</td>
                  <td className="p-3 text-gray-600">{order.created_at ? new Date(order.created_at).toLocaleString('ru-KZ') : '—'}</td>
                  <td className="p-3">{order.customer_name}</td>
                  <td className="p-3">{order.phone}</td>
                  <td className="p-3">{order.totals?.total_boxes ?? '—'}</td>
                  <td className="p-3">{order.totals?.subtotal != null ? Number(order.totals.subtotal).toLocaleString('ru-KZ') + ' ₸' : '—'}</td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
    </div>
  );
}
