import { Link, useSearchParams } from 'react-router-dom';

export default function Success() {
  const [searchParams] = useSearchParams();
  const orderNumber = searchParams.get('number');

  return (
    <div className="max-w-xl mx-auto text-center py-12">
      <h1 className="text-3xl font-bold mb-4">Спасибо за заказ!</h1>
      {orderNumber ? (
        <p className="text-lg text-gray-600 mb-6">
          Ваш заказ <strong>#{orderNumber}</strong> принят. Данные сохранены в браузере (без сервера отправка на email недоступна).
        </p>
      ) : (
        <p className="text-lg text-gray-600 mb-6">Ваш заказ принят.</p>
      )}
      <Link to="/catalog" className="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800">Вернуться в каталог</Link>
    </div>
  );
}
