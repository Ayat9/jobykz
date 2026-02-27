import { Link } from 'react-router-dom';
import { useCart } from '../context/CartContext';
import { getSettings } from '../store';

export default function Layout({ children }) {
  const { cart_box_count } = useCart();
  const settings = getSettings();

  return (
    <div className="min-h-screen flex flex-col bg-gray-50 text-gray-900">
      <header className="bg-white border-b border-gray-200">
        <div className="container mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-4">
          <Link to="/" className="flex items-center gap-2 text-xl font-semibold">
            {settings.logo_base64 && <img src={settings.logo_base64} alt="" className="h-8 object-contain" />}
            {settings.company_name || 'Каталог'}
          </Link>
          <nav className="flex items-center gap-4">
            <Link to="/" className="text-gray-600 hover:text-gray-900">Главная</Link>
            <Link to="/catalog" className="text-gray-600 hover:text-gray-900">Каталог</Link>
            <Link to="/cart" className="text-gray-600 hover:text-gray-900">
              Заказ ({cart_box_count})
            </Link>
            <Link to="/admin" className="text-gray-500 hover:text-gray-900 text-sm">Админ панель</Link>
          </nav>
        </div>
      </header>

      <main className="container mx-auto px-4 py-8 flex-1">
        {children}
      </main>

      <footer className="bg-gray-800 text-gray-300 mt-auto">
        <div className="container mx-auto px-4 py-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
              <h3 className="font-semibold text-white mb-2">{settings.company_name}</h3>
              {settings.address && <p>{settings.address}</p>}
            </div>
            <div>
              <h3 className="font-semibold text-white mb-2">Контакты</h3>
              {settings.phone && <p><a href={`tel:${settings.phone}`} className="hover:text-white">{settings.phone}</a></p>}
              {settings.email && <p><a href={`mailto:${settings.email}`} className="hover:text-white">{settings.email}</a></p>}
              {settings.whatsapp_url && <p><a href={settings.whatsapp_url} target="_blank" rel="noopener" className="hover:text-white">WhatsApp</a></p>}
            </div>
            <div>
              <h3 className="font-semibold text-white mb-2">Соцсети</h3>
              <div className="flex gap-3">
                {settings.instagram_url && <a href={settings.instagram_url} target="_blank" rel="noopener" className="hover:text-white">Instagram</a>}
                {settings.tiktok_url && <a href={settings.tiktok_url} target="_blank" rel="noopener" className="hover:text-white">TikTok</a>}
              </div>
            </div>
          </div>
          <p className="mt-6 text-sm text-gray-500">&copy; {new Date().getFullYear()} {settings.company_name}</p>
        </div>
      </footer>
    </div>
  );
}
