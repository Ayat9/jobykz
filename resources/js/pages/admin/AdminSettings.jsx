import { useState, useEffect } from 'react';
import { getSettings, setSettings } from '../../store';

export default function AdminSettings() {
  const [settings, setSettingsState] = useState(getSettings());
  const [saved, setSaved] = useState(false);

  useEffect(() => {
    setSettingsState(getSettings());
  }, []);

  const handleChange = (key, value) => {
    setSettingsState(s => ({ ...s, [key]: value }));
    setSaved(false);
  };

  const handleLogo = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const r = new FileReader();
    r.onload = () => {
      handleChange('logo_base64', r.result);
    };
    r.readAsDataURL(file);
    e.target.value = '';
  };

  const save = () => {
    setSettings(settings);
    setSaved(true);
    setTimeout(() => setSaved(false), 2000);
  };

  return (
    <div>
      <h1 className="text-2xl font-bold mb-4">Настройки сайта</h1>
      <div className="bg-white border border-gray-200 rounded-lg p-6 max-w-xl">
        <div className="mb-4">
          <label className="block text-sm font-medium text-gray-700 mb-1">Название сайта (в шапке)</label>
          <input
            type="text"
            value={settings.company_name || ''}
            onChange={(e) => handleChange('company_name', e.target.value)}
            className="w-full border rounded px-3 py-2"
            placeholder="ООО «Пример»"
          />
        </div>
        <div className="mb-4">
          <label className="block text-sm font-medium text-gray-700 mb-1">Логотип</label>
          {settings.logo_base64 && (
            <div className="mb-2">
              <img src={settings.logo_base64} alt="Лого" className="h-12 object-contain border rounded" />
            </div>
          )}
          <input type="file" accept="image/*" onChange={handleLogo} className="block" />
          <p className="text-xs text-gray-500 mt-1">Рекомендуемый размер: до 200×60 px</p>
        </div>
        <button type="button" onClick={save} className="bg-gray-900 text-white px-4 py-2 rounded">
          {saved ? 'Сохранено' : 'Сохранить'}
        </button>
      </div>
    </div>
  );
}
