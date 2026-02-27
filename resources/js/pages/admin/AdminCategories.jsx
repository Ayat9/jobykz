import { useState, useEffect } from 'react';
import { getCategories, setCategories } from '../../store';

function slugify(s) {
  return s.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9а-яё\-]/gi, '');
}

export default function AdminCategories() {
  const [categories, setCategoriesState] = useState([]);
  const [editing, setEditing] = useState(null);
  const [form, setForm] = useState({ name: '', slug: '' });

  useEffect(() => {
    setCategoriesState(getCategories());
  }, []);

  const save = () => {
    if (!form.name.trim()) return;
    const slug = form.slug.trim() || slugify(form.name);
    const next = [...categories];
    if (editing !== null) {
      next[editing] = { ...next[editing], name: form.name.trim(), slug };
    } else {
      const id = Math.max(0, ...categories.map(c => c.id)) + 1;
      next.push({ id, name: form.name.trim(), slug });
    }
    setCategories(next);
    setCategoriesState(next);
    setEditing(null);
    setForm({ name: '', slug: '' });
  };

  const remove = (index) => {
    if (!window.confirm('Удалить категорию?')) return;
    const next = categories.filter((_, i) => i !== index);
    setCategories(next);
    setCategoriesState(next);
    setEditing(null);
  };

  return (
    <div>
      <h1 className="text-2xl font-bold mb-4">Категории</h1>
      <div className="bg-white border border-gray-200 rounded-lg p-4 mb-6">
        <h2 className="font-semibold mb-3">{editing !== null ? 'Редактировать' : 'Новая категория'}</h2>
        <div className="flex flex-wrap gap-3">
          <input type="text" placeholder="Название" value={form.name} onChange={(e) => setForm(f => ({ ...f, name: e.target.value }))} className="border rounded px-3 py-2 w-48" />
          <input type="text" placeholder="Slug (латиница)" value={form.slug} onChange={(e) => setForm(f => ({ ...f, slug: e.target.value }))} className="border rounded px-3 py-2 w-48" />
          <button type="button" onClick={save} className="bg-gray-900 text-white px-4 py-2 rounded">Сохранить</button>
          {editing !== null && <button type="button" onClick={() => { setEditing(null); setForm({ name: '', slug: '' }); }} className="border rounded px-4 py-2">Отмена</button>}
        </div>
      </div>
      <ul className="space-y-2">
        {categories.map((cat, i) => (
          <li key={cat.id} className="flex items-center gap-4 p-3 bg-white border rounded">
            <span className="font-medium">{cat.name}</span>
            <span className="text-gray-500 text-sm">{cat.slug}</span>
            <button type="button" onClick={() => { setEditing(i); setForm({ name: cat.name, slug: cat.slug }); }} className="text-blue-600 text-sm">Изменить</button>
            <button type="button" onClick={() => remove(i)} className="text-red-600 text-sm">Удалить</button>
          </li>
        ))}
      </ul>
    </div>
  );
}
