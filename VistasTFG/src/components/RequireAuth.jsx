import React from 'react';
import { useAuth } from '../contexts/AuthContext.jsx';
import { Navigate, Outlet } from 'react-router-dom';

export default function RequireAuth() {
  const { user, loading } = useAuth();

  if (loading) {
    return (
      <div className="flex h-screen items-center justify-center">
        Cargando...
      </div>
    );
  }

  if (!user) {
    return <Navigate to="/login" replace />;
  }

  return <Outlet />;
}