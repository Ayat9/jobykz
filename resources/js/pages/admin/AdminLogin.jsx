import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';
import { getAdminAuth } from '../../store';

export default function AdminLogin() {
  const navigate = useNavigate();
  const { login, registerFirst, resetPassword } = useAuth();
  const [mode, setMode] = useState('login');
  const [loginName, setLoginName] = useState('admin');
  const [password, setPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [secretCode, setSecretCode] = useState('');
  const [message, setMessage] = useState('');
  const [role, setRole] = useState('admin');

  const hasAdmin = !!getAdminAuth();

  const handleLogin = (e) => {
    e.preventDefault();
    setMessage('');
    if (login(loginName, password)) {
      navigate('/admin');
    } else {
      setMessage('Неверный логин или пароль.');
    }
  };

  const handleRegister = (e) => {
    e.preventDefault();
    setMessage('');
    if (registerFirst(loginName, password, role)) {
      navigate('/admin');
    } else {
      setMessage('Админ уже создан. Войдите или сбросьте пароль.');
    }
  };

  const handleReset = (e) => {
    e.preventDefault();
    setMessage('');
    if (resetPassword(secretCode, newPassword)) {
      setMessage('Пароль изменён. Войдите с новым паролем.');
      setMode('login');
      setSecretCode('');
      setNewPassword('');
    } else {
      setMessage('Неверный секретный код.');
    }
  };

  return (
    <div className="max-w-md mx-auto mt-12 p-6 bg-white border border-gray-200 rounded-lg shadow">
      <h1 className="text-2xl font-bold mb-6">Вход в админ панель</h1>
      {message && <p className="mb-4 p-2 rounded bg-amber-50 text-amber-800 text-sm">{message}</p>}

      {mode === 'login' && (
        <form onSubmit={handleLogin} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Логин</label>
            <input type="text" value={loginName} onChange={(e) => setLoginName(e.target.value)} className="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Пароль</label>
            <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} className="w-full border rounded px-3 py-2" required />
          </div>
          <button type="submit" className="w-full bg-gray-900 text-white py-2 rounded">Войти</button>
          {!hasAdmin && <button type="button" onClick={() => setMode('register')} className="w-full text-gray-600 text-sm mt-2">Создать первого администратора</button>}
          {hasAdmin && <button type="button" onClick={() => setMode('reset')} className="w-full text-gray-600 text-sm mt-2">Сбросить пароль</button>}
        </form>
      )}

      {mode === 'register' && (
        <form onSubmit={handleRegister} className="space-y-4">
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Логин</label>
            <input type="text" value={loginName} onChange={(e) => setLoginName(e.target.value)} className="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Пароль</label>
            <input type="password" value={password} onChange={(e) => setPassword(e.target.value)} className="w-full border rounded px-3 py-2" required />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Роль</label>
            <select value={role} onChange={(e) => setRole(e.target.value)} className="w-full border rounded px-3 py-2">
              <option value="admin">Администратор</option>
            </select>
          </div>
          <button type="submit" className="w-full bg-gray-900 text-white py-2 rounded">Создать</button>
          <button type="button" onClick={() => setMode('login')} className="w-full text-gray-600 text-sm mt-2">Назад к входу</button>
        </form>
      )}

      {mode === 'reset' && (
        <form onSubmit={handleReset} className="space-y-4">
          <p className="text-sm text-gray-600">Без сервера сброс по почте недоступен. Введите секретный код и новый пароль. Код по умолчанию: <code className="bg-gray-100 px-1 rounded">jobykz_reset_2024</code> (меняется в store.js).</p>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Секретный код</label>
            <input type="text" value={secretCode} onChange={(e) => setSecretCode(e.target.value)} className="w-full border rounded px-3 py-2" placeholder="Код сброса" required />
          </div>
          <div>
            <label className="block text-sm font-medium text-gray-700 mb-1">Новый пароль</label>
            <input type="password" value={newPassword} onChange={(e) => setNewPassword(e.target.value)} className="w-full border rounded px-3 py-2" required />
          </div>
          <button type="submit" className="w-full bg-gray-900 text-white py-2 rounded">Сбросить пароль</button>
          <button type="button" onClick={() => setMode('login')} className="w-full text-gray-600 text-sm mt-2">Назад к входу</button>
        </form>
      )}
    </div>
  );
}
