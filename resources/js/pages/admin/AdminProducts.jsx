import { useState, useEffect } from 'react';
import { getProducts, setProducts, getCategories, getCatalog } from '../../store';

function slugify(s) {
  return s.toLowerCase().replace(/\s+/g, '-').replace(/[^a-z0-9а-яё\-]/gi, '');
}

const emptyProduct = {
  name: '', slug: '', sku: '', description: '',
  category_id: 1, price_per_box: 0, units_per_box: 1,
  box_length_cm: null, box_width_cm: null, box_height_cm: null, box_weight_kg: null,
  images: [], modifications: [], is_active: true,
};

export default function AdminProducts() {
  const [products, setProductsState] = useState([]);
  const [categories, setCategoriesState] = useState([]);
  const [editingId, setEditingId] = useState(null);
  const [form, setForm] = useState({ ...emptyProduct });
  const [filter, setFilter] = useState({ category: '', search: '', sort: 'name', dir: 'asc' });

  useEffect(() => {
    setProductsState(getProducts());
    setCategoriesState(getCategories());
  }, []);

  const list = getCatalog({
    categorySlug: filter.category || undefined,
    search: filter.search || undefined,
    sortBy: filter.sort,
    sortDir: filter.dir,
  });
  const listAll = getProducts();

  const save = () => {
    if (!form.name.trim()) return;
    const slug = form.slug.trim() || slugify(form.name);
    const next = listAll.map(p => ({ ...p }));
    const payload = {
      ...form,
      name: form.name.trim(),
      slug,
      category_id: Number(form.category_id),
      price_per_box: Number(form.price_per_box) || 0,
      units_per_box: Number(form.units_per_box) || 1,
      box_length_cm: form.box_length_cm ? Number(form.box_length_cm) : null,
      box_width_cm: form.box_width_cm ? Number(form.box_width_cm) : null,
      box_height_cm: form.box_height_cm ? Number(form.box_height_cm) : null,
      box_weight_kg: form.box_weight_kg ? Number(form.box_weight_kg) : null,
      modifications: Array.isArray(form.modifications) ? form.modifications : [],
    };
    if (editingId !== null) {
      const i = next.findIndex(p => p.id === editingId);
      if (i >= 0) next[i] = { ...next[i], ...payload };
    } else {
      const id = Math.max(0, ...next.map(p => p.id)) + 1;
      next.push({ id, ...payload });
    }
    setProducts(next);
    setProductsState(next);
    setEditingId(null);
    setForm({ ...emptyProduct });
  };

  const remove = (id) => {
    if (!window.confirm('Удалить товар?')) return;
    const next = listAll.filter(p => p.id !== id);
    setProducts(next);
    setProductsState(next);
    setEditingId(null);
  };

  const addImage = (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    const r = new FileReader();
    r.onload = () => {
      setForm(f => ({ ...f, images: [...(f.images || []), r.result] }));
    };
    r.readAsDataURL(file);
    e.target.value = '';
  };

  const removeImage = (index) => {
    setForm(f => ({ ...f, images: (f.images || []).filter((_, i) => i !== index) }));
  };

  const addModification = () => {
    setForm(f => ({ ...f, modifications: [...(f.modifications || []), { name: '', options: [''] }] }));
  };

  const updateModification = (index, field, value) => {
    setForm(f => {
      const m = [...(f.modifications || [])];
      m[index] = { ...m[index], [field]: value };
      return { ...f, modifications: m };
    });
  };

  const updateModOption = (modIndex, optIndex, value) => {
    setForm(f => {
      const m = [...(f.modifications || [])];
      const opts = [...(m[modIndex].options || [])];
      opts[optIndex] = value;
      m[modIndex] = { ...m[modIndex], options: opts };
      return { ...f, modifications: m };
    });
  };

  const openEdit = (p) => {
    setEditingId(p.id);
    setForm({
      name: p.name, slug: p.slug, sku: p.sku || '', description: p.description || '',
      category_id: p.category_id, price_per_box: p.price_per_box, units_per_box: p.units_per_box || 1,
      box_length_cm: p.box_length_cm ?? '', box_width_cm: p.box_width_cm ?? '', box_height_cm: p.box_height_cm ?? '', box_weight_kg: p.box_weight_kg ?? '',
      images: p.images || [], modifications: (p.modifications || []).length ? p.modifications : [], is_active: p.is_active !== false,
    });
  };

  return (
    <div>
      <h1 className="text-2xl font-bold mb-4">Товары</h1>
      <div className="flex flex-wrap gap-4 mb-4">
        <select value={filter.category} onChange={(e) => setFilter(f => ({ ...f, category: e.target.value }))} className="border rounded px-3 py-2">
          <option value="">Все категории</option>
          {categories.map(c => <option key={c.id} value={c.slug}>{c.name}</option>)}
        </select>
        <input type="text" placeholder="Поиск" value={filter.search} onChange={(e) => setFilter(f => ({ ...f, search: e.target.value }))} className="border rounded px-3 py-2 w-48" />
        <select value={filter.sort} onChange={(e) => setFilter(f => ({ ...f, sort: e.target.value }))} className="border rounded px-3 py-2">
          <option value="name">По названию</option>
          <option value="price_per_box">По цене</option>
        </select>
        <button type="button" onClick={() => setFilter(f => ({ ...f, dir: f.dir === 'asc' ? 'desc' : 'asc' }))} className="border rounded px-3 py-2">{filter.dir === 'asc' ? '↑' : '↓'}</button>
      </div>

      <div className="bg-white border border-gray-200 rounded-lg p-4 mb-6">
        <h2 className="font-semibold mb-3">{editingId !== null ? 'Редактировать товар' : 'Новый товар'}</h2>
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <input type="text" placeholder="Название" value={form.name} onChange={(e) => setForm(f => ({ ...f, name: e.target.value }))} className="w-full border rounded px-3 py-2 mb-2" />
            <input type="text" placeholder="Slug" value={form.slug} onChange={(e) => setForm(f => ({ ...f, slug: e.target.value }))} className="w-full border rounded px-3 py-2 mb-2" />
            <input type="text" placeholder="Артикул (SKU)" value={form.sku} onChange={(e) => setForm(f => ({ ...f, sku: e.target.value }))} className="w-full border rounded px-3 py-2 mb-2" />
            <textarea placeholder="Описание" value={form.description} onChange={(e) => setForm(f => ({ ...f, description: e.target.value }))} rows={2} className="w-full border rounded px-3 py-2 mb-2" />
            <select value={form.category_id} onChange={(e) => setForm(f => ({ ...f, category_id: Number(e.target.value) }))} className="w-full border rounded px-3 py-2 mb-2">
              {categories.map(c => <option key={c.id} value={c.id}>{c.name}</option>)}
            </select>
            <div className="flex gap-2 mb-2">
              <input type="number" placeholder="Цена за коробку" value={form.price_per_box || ''} onChange={(e) => setForm(f => ({ ...f, price_per_box: e.target.value }))} className="border rounded px-3 py-2 w-32" />
              <input type="number" placeholder="Штук в коробке" value={form.units_per_box || ''} onChange={(e) => setForm(f => ({ ...f, units_per_box: e.target.value }))} className="border rounded px-3 py-2 w-32" />
            </div>
            <div className="flex gap-2 mb-2">
              <input type="number" placeholder="Длина см" value={form.box_length_cm ?? ''} onChange={(e) => setForm(f => ({ ...f, box_length_cm: e.target.value }))} className="border rounded px-3 py-2 w-24" />
              <input type="number" placeholder="Ширина см" value={form.box_width_cm ?? ''} onChange={(e) => setForm(f => ({ ...f, box_width_cm: e.target.value }))} className="border rounded px-3 py-2 w-24" />
              <input type="number" placeholder="Высота см" value={form.box_height_cm ?? ''} onChange={(e) => setForm(f => ({ ...f, box_height_cm: e.target.value }))} className="border rounded px-3 py-2 w-24" />
              <input type="number" placeholder="Вес кг" value={form.box_weight_kg ?? ''} onChange={(e) => setForm(f => ({ ...f, box_weight_kg: e.target.value }))} className="border rounded px-3 py-2 w-24" />
            </div>
            <label className="flex items-center gap-2 mb-2">
              <input type="checkbox" checked={form.is_active} onChange={(e) => setForm(f => ({ ...f, is_active: e.target.checked }))} />
              Показывать на сайте
            </label>
          </div>
          <div>
            <p className="text-sm font-medium text-gray-700 mb-1">Фото</p>
            <input type="file" accept="image/*" onChange={addImage} className="mb-2" />
            <div className="flex flex-wrap gap-2">
              {(form.images || []).map((src, i) => (
                <div key={i} className="relative">
                  <img src={src} alt="" className="w-20 h-20 object-cover rounded border" />
                  <button type="button" onClick={() => removeImage(i)} className="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded text-xs">×</button>
                </div>
              ))}
            </div>
            <p className="text-sm font-medium text-gray-700 mt-3 mb-1">Модификации (варианты)</p>
            <button type="button" onClick={addModification} className="text-sm text-blue-600 hover:underline mb-2">+ Добавить</button>
            {(form.modifications || []).map((mod, mi) => (
              <div key={mi} className="border rounded p-2 mb-2">
                <input type="text" placeholder="Название (напр. Цвет)" value={mod.name} onChange={(e) => updateModification(mi, 'name', e.target.value)} className="border rounded px-2 py-1 w-32 mr-2" />
                {(mod.options || []).map((opt, oi) => (
                  <input key={oi} type="text" placeholder="Значение" value={opt} onChange={(e) => updateModOption(mi, oi, e.target.value)} className="border rounded px-2 py-1 w-24 mr-1 mb-1" />
                ))}
              </div>
            ))}
          </div>
        </div>
        <button type="button" onClick={save} className="bg-gray-900 text-white px-4 py-2 rounded mt-2">Сохранить</button>
        {editingId !== null && <button type="button" onClick={() => { setEditingId(null); setForm({ ...emptyProduct }); }} className="ml-2 border rounded px-4 py-2">Отмена</button>}
      </div>

      <div className="border rounded overflow-hidden">
        <table className="w-full text-sm">
          <thead className="bg-gray-50"><tr><th className="text-left p-2">Название</th><th className="text-left p-2">Категория</th><th className="text-left p-2">Цена</th><th className="p-2"></th></tr></thead>
          <tbody>
            {list.map(p => (
              <tr key={p.id} className="border-t">
                <td className="p-2">{p.name}</td>
                <td className="p-2">{categories.find(c => c.id === p.category_id)?.name}</td>
                <td className="p-2">{Number(p.price_per_box).toLocaleString('ru-KZ')} ₸</td>
                <td className="p-2">
                  <button type="button" onClick={() => openEdit(p)} className="text-blue-600 text-sm mr-2">Изменить</button>
                  <button type="button" onClick={() => remove(p.id)} className="text-red-600 text-sm">Удалить</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  );
}
