import { Link } from 'react-router-dom';
import { getSettings, getCategoriesWithCount, getProducts } from '../store';

export default function Home() {
  const settings = getSettings();
  const categories = getCategoriesWithCount();
  const featured = getProducts().filter(p => p.is_active).slice(0, 8);

  return (
    <>
      <section className="mb-12">
        <h1 className="text-3xl font-bold mb-2">Продукция компании</h1>
        <p className="text-gray-600 mb-6">Оптовые поставки. Заказ в коробках с расчётом штук, веса и кубатуры.</p>
        <Link to="/catalog" className="inline-block bg-gray-900 text-white px-6 py-3 rounded-lg hover:bg-gray-800">Каталог</Link>
        <span className="ml-4 text-gray-500 text-sm">
          <Link to="/admin" className="hover:text-gray-700 underline">Вход в админ панель</Link>
        </span>
      </section>

      {categories.length > 0 && (
        <section className="mb-12">
          <h2 className="text-2xl font-semibold mb-4">Категории</h2>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            {categories.map((cat) => (
              <Link key={cat.id} to={`/catalog?category=${cat.slug}`} className="border border-gray-200 rounded-lg p-4 hover:border-gray-400 hover:shadow">
                <span className="font-medium">{cat.name}</span>
                <span className="text-gray-500 text-sm"> ({cat.products_count})</span>
              </Link>
            ))}
          </div>
        </section>
      )}

      {featured.length > 0 && (
        <section className="mb-12">
          <h2 className="text-2xl font-semibold mb-4">Товары</h2>
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {featured.map((product) => (
              <Link key={product.id} to={`/product/${product.slug}`} className="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg">
                {product.images?.length > 0 ? (
                  <img src={product.images[0]} alt={product.name} className="w-full h-48 object-cover" />
                ) : (
                  <div className="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Нет фото</div>
                )}
                <div className="p-3">
                  <h3 className="font-medium">{product.name}</h3>
                  <p className="text-gray-600">{Number(product.price_per_box).toLocaleString('ru-KZ')} ₸ / коробка</p>
                </div>
              </Link>
            ))}
          </div>
          <div className="mt-4">
            <Link to="/catalog" className="text-gray-600 hover:text-gray-900">Все товары →</Link>
          </div>
        </section>
      )}

      <section className="mb-12 grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
          <h2 className="text-xl font-semibold mb-2">Контакты</h2>
          {settings.phone && <p>Тел: <a href={`tel:${settings.phone}`} className="text-blue-600 hover:underline">{settings.phone}</a></p>}
          {settings.whatsapp_url && <p><a href={settings.whatsapp_url} target="_blank" rel="noopener" className="text-blue-600 hover:underline">WhatsApp</a></p>}
          {settings.email && <p>Email: <a href={`mailto:${settings.email}`} className="text-blue-600 hover:underline">{settings.email}</a></p>}
          {settings.address && <p>Адрес: {settings.address}</p>}
        </div>
        <div>
          <h2 className="text-xl font-semibold mb-2">Соцсети</h2>
          <div className="flex gap-4">
            {settings.instagram_url && <a href={settings.instagram_url} target="_blank" rel="noopener" className="text-gray-600 hover:text-gray-900">Instagram</a>}
            {settings.tiktok_url && <a href={settings.tiktok_url} target="_blank" rel="noopener" className="text-gray-600 hover:text-gray-900">TikTok</a>}
          </div>
        </div>
      </section>

      {settings.map_iframe && (
        <section className="mb-8">
          <h2 className="text-xl font-semibold mb-2">Карта</h2>
          <div className="aspect-video max-w-3xl rounded overflow-hidden border border-gray-200" dangerouslySetInnerHTML={{ __html: settings.map_iframe }} />
        </section>
      )}
    </>
  );
}
