import { Link, useParams } from 'react-router-dom';
import { useState } from 'react';
import { getProductBySlug } from '../store';
import { useCart } from '../context/CartContext';

export default function Product() {
  const { slug } = useParams();
  const product = getProductBySlug(slug);
  const [boxes, setBoxes] = useState(1);
  const [message, setMessage] = useState('');
  const { add } = useCart();

  if (!product) return <div className="py-8">Товар не найден.</div>;

  const handleAdd = (e) => {
    e.preventDefault();
    setMessage('');
    add(product.id, boxes);
    setMessage('Добавлено в заказ.');
  };

  return (
    <>
      <nav className="text-sm text-gray-500 mb-4">
        <Link to="/catalog" className="hover:text-gray-700">Каталог</Link>
        <span className="mx-1">/</span>
        <span>{product.name}</span>
      </nav>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div>
          {product.images?.length > 0 ? (
            <img src={product.images[0]} alt={product.name} className="w-full rounded-lg border border-gray-200" />
          ) : (
            <div className="w-full aspect-square bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">Нет фото</div>
          )}
        </div>
        <div>
          <h1 className="text-2xl font-bold mb-2">{product.name}</h1>
          {product.sku && <p className="text-gray-500 mb-4">Артикул: {product.sku}</p>}
          {product.description && <div className="prose mb-6 whitespace-pre-wrap">{product.description}</div>}

          {product.modifications?.length > 0 && (
            <ul className="space-y-1 mb-4 text-sm">
              {product.modifications.map((mod, i) => (
                <li key={i}><strong>{mod.name}:</strong> {(mod.options || []).join(', ')}</li>
              ))}
            </ul>
          )}
          <ul className="space-y-2 mb-6">
            <li><strong>Цена за коробку:</strong> {Number(product.price_per_box).toLocaleString('ru-KZ')} ₸</li>
            <li><strong>Штук в коробке:</strong> {product.units_per_box}</li>
            {product.box_weight_kg && <li><strong>Вес коробки:</strong> {product.box_weight_kg} кг</li>}
            {product.box_length_cm && product.box_width_cm && product.box_height_cm && (
              <>
                <li><strong>Габариты коробки:</strong> {product.box_length_cm} × {product.box_width_cm} × {product.box_height_cm} см</li>
                <li><strong>Объём коробки:</strong> {product.box_volume_m3.toFixed(6)} м³</li>
              </>
            )}
          </ul>

          <form onSubmit={handleAdd} className="flex flex-wrap items-end gap-4">
            <div>
              <label htmlFor="boxes" className="block text-sm font-medium text-gray-700 mb-1">Количество коробок</label>
              <input type="number" id="boxes" min={1} max={9999} value={boxes} onChange={(e) => setBoxes(Number(e.target.value))} className="border border-gray-300 rounded px-3 py-2 w-24" />
            </div>
            <button type="submit" className="bg-gray-900 text-white px-6 py-2 rounded-lg hover:bg-gray-800">Добавить в заказ</button>
          </form>
          {message && <p className="mt-2 text-green-600">{message}</p>}
        </div>
      </div>
    </>
  );
}
