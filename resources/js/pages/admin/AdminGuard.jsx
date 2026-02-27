import { Navigate, Outlet } from 'react-router-dom';
import { useAuth } from '../../context/AuthContext';

export default function AdminGuard() {
  const { isAuth } = useAuth();
  if (!isAuth) return <Navigate to="/admin/login" replace />;
  return <Outlet />;
}
