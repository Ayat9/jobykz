import { Link } from 'react-router-dom';
import { useCart } from '../context/CartContext';

export default function Cart() {
  const { items, totals, update, remove } = useCart();

  if (items.length === 0) {
    return (
      <>
        <h1 className="text-3xl font-bold mb-6">Ваш заказ</h1>
        <p className="text-gray-500">Корзина пуста.</p>
        <Link to="/catalog" className="inline-block mt-4 text-blue-600 hover:underline">Перейти в каталог</Link>
      </>
    );
  }

  return (
    <>
      <h1 className="text-3xl font-bold mb-6">Ваш заказ</h1>

      <div className="overflow-x-auto">
        <table className="w-full border border-gray-200 rounded-lg">
          <thead className="bg-gray-100">
            <tr>
              <th className="text-left p-3">Товар</th>
              <th className="text-left p-3">Коробок</th>
              <th className="text-left p-3">Штук</th>
              <th className="text-left p-3">Вес (кг)</th>
              <th className="text-left p-3">Объём (м³)</th>
              <th className="text-left p-3">Сумма</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            {items.map((item) => (
              <tr key={item.product_id} className="border-t border-gray-200">
                <td className="p-3">
                  <Link to={`/product/${item.product.slug}`} className="hover:underline">{item.product.name}</Link>
                </td>
                <td className="p-3">
                  <input
                    type="number"
                    min={1}
                    max={9999}
                    value={item.boxes}
                    onChange={(e) => update(item.product_id, Number(e.target.value))}
                    className="w-20 border rounded px-2 py-1"
                  />
                </td>
                <td className="p-3">{item.total_units}</td>
                <td className="p-3">{Number(item.total_weight_kg).toFixed(2)}</td>
                <td className="p-3">{Number(item.total_volume_m3).toFixed(6)}</td>
                <td className="p-3">{Number(item.line_total).toLocaleString('ru-KZ')} ₸</td>
                <td className="p-3">
                  <button type="button" onClick={() => remove(item.product_id)} className="text-red-600 hover:underline text-sm">Удалить</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      <div className="mt-8 p-6 bg-gray-100 rounded-lg max-w-md">
        <h2 className="font-semibold mb-2">Итого</h2>
        <p>Коробок: <strong>{totals.total_boxes}</strong></p>
        <p>Штук: <strong>{totals.total_units}</strong></p>
        <p>Вес: <strong>{totals.total_weight_kg} кг</strong> ({totals.total_weight_tonnes} т)</p>
        <p>Кубатура: <strong>{totals.total_volume_m3} м³</strong></p>
        <p className="mt-2 text-lg">Сумма: <strong>{Number(totals.subtotal).toLocaleString('ru-KZ')} ₸</strong></p>
      </div>

      <div className="mt-6 flex gap-4">
        <Link to="/catalog" className="text-gray-600 hover:underline">Продолжить выбор</Link>
        <Link to="/checkout" className="bg-gray-900 text-white px-6 py-2 rounded-lg hover:bg-gray-800">Оформить заказ</Link>
      </div>
    </>
  );
}
