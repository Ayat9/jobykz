import React, { createContext, useContext, useState, useCallback } from 'react';
import { getAdminAuth, setAdminAuth, RESET_SECRET } from '../store';

const AuthContext = createContext(null);

export function AuthProvider({ children }) {
  const [auth, setAuthState] = useState(getAdminAuth);

  const login = useCallback((loginName, password) => {
    const stored = getAdminAuth();
    if (stored && stored.login === loginName && stored.password === password) {
      setAuthState(stored);
      return true;
    }
    return false;
  }, []);

  const logout = useCallback(() => {
    setAdminAuth(null);
    setAuthState(null);
  }, []);

  const registerFirst = useCallback((loginName, password, role = 'admin') => {
    const stored = getAdminAuth();
    if (stored) return false;
    const data = { login: loginName, password, role };
    setAdminAuth(data);
    setAuthState(data);
    return true;
  }, []);

  const changePassword = useCallback((currentPassword, newPassword) => {
    const stored = getAdminAuth();
    if (!stored || stored.password !== currentPassword) return false;
    setAdminAuth({ ...stored, password: newPassword });
    return true;
  }, []);

  const resetPassword = useCallback((secretCode, newPassword) => {
    if (secretCode !== RESET_SECRET) return false;
    const stored = getAdminAuth();
    setAdminAuth(stored ? { ...stored, password: newPassword } : { login: 'admin', password: newPassword, role: 'admin' });
    setAuthState(getAdminAuth());
    return true;
  }, []);

  const value = {
    auth,
    isAuth: !!auth,
    role: auth?.role,
    login,
    logout,
    registerFirst,
    changePassword,
    resetPassword,
  };

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used inside AuthProvider');
  return ctx;
}
