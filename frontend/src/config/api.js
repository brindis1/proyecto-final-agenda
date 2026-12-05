let cachedApiUrl = null;

export async function getApiUrl() {
  if (cachedApiUrl) {
    return cachedApiUrl;
  }

  const response = await fetch('./config.json', { cache: 'no-store' });
  if (!response.ok) {
    throw new Error('No se pudo cargar el archivo de configuración ./config.json');
  }

  const config = await response.json();
  if (!config || !config.API_URL) {
    throw new Error('Falta la propiedad API_URL en ./config.json');
  }

  cachedApiUrl = String(config.API_URL).replace(/\/+$/, '');
  return cachedApiUrl;
}

