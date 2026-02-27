import { Link, Outlet, useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';

export default function AdminLayout() {
  const { logout, auth } = useAuth();
  const navigate = useNavigate();

  const handleLogout = () => {
    logout();
    navigate('/admin/login');
  };

  return (
    <div className="flex min-h-[60vh] gap-6">
      <aside className="w-56 shrink-0 bg-white border border-gray-200 rounded-lg p-4 h-fit">
        <h2 className="font-semibold text-gray-900 mb-4">Админ панель</h2>
        <nav className="space-y-1">
          <Link to="/admin" className="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Заказы</Link>
          <Link to="/admin/categories" className="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Категории</Link>
          <Link to="/admin/products" className="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Товары</Link>
          <Link to="/admin/settings" className="block px-3 py-2 rounded text-gray-700 hover:bg-gray-100">Настройки сайта</Link>
        </nav>
        <div className="mt-6 pt-4 border-t">
          <span className="text-sm text-gray-500 block px-3">{auth?.login} ({auth?.role})</span>
          <button type="button" onClick={handleLogout} className="mt-2 block px-3 py-1 text-sm text-red-600 hover:underline">Выход</button>
        </div>
      </aside>
      <div className="flex-1 min-w-0">
        <Outlet />
      </div>
    </div>
  );
}
