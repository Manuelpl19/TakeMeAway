import { useEffect, useState } from 'react';

// No hay un GET público: cualquier respuesta HTTP (también 401) indica que el servidor ya está despierto.
const HEALTH_URL = `${import.meta.env.VITE_API_URL}/usuarios/me`;

export default function ServerWakeBanner() {
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    let done = false;
    let retry;
    const showTimer = setTimeout(() => { if (!done) setVisible(true); }, 1500);

    const ping = () => {
      fetch(HEALTH_URL, { headers: { Accept: 'application/json' } })
        .then(() => { done = true; setVisible(false); })
        .catch(() => { if (!done) retry = setTimeout(ping, 3000); });
    };
    ping();

    return () => { done = true; clearTimeout(showTimer); clearTimeout(retry); };
  }, []);

  if (!visible) return null;

  return (
    <div role="status" className="bg-amber-50 border-b border-amber-200 text-amber-900 text-sm text-center px-4 py-2">
      Despertando el servidor gratuito… la primera carga puede tardar hasta 30 segundos.
    </div>
  );
}
