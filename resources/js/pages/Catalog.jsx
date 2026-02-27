import { Link, useSearchParams } from 'react-router-dom';
import { useMemo } from 'react';
import { getCategories, getCatalog } from '../store';

export default function Catalog() {
  const [searchParams, setSearchParams] = useSearchParams();
  const category = searchParams.get('category') || '';
  const search = searchParams.get('search') || '';
  const sortBy = searchParams.get('sort') || 'name';
  const sortDir = searchParams.get('dir') || 'asc';

  const categories = getCategories();
  const list = useMemo(() => getCatalog({ categorySlug: category || undefined, search: search || undefined, sortBy, sortDir }), [category, search, sortBy, sortDir]);

  const handleSubmit = (e) => {
    e.preventDefault();
    const form = e.target;
    const next = new URLSearchParams(searchParams);
    next.set('category', form.category.value || '');
    next.set('search', form.search.value || '');
    setSearchParams(next);
  };

  const setSort = (by, dir) => {
    const next = new URLSearchParams(searchParams);
    next.set('sort', by);
    next.set('dir', dir);
    setSearchParams(next);
  };

  return (
    <>
      <h1 className="text-3xl font-bold mb-6">Каталог</h1>

      <form onSubmit={handleSubmit} className="flex flex-wrap gap-4 mb-4">
        <select name="category" className="border border-gray-300 rounded px-3 py-2" defaultValue={category}>
          <option value="">Все категории</option>
          {categories.map((cat) => (
            <option key={cat.id} value={cat.slug}>{cat.name}</option>
          ))}
        </select>
        <input type="text" name="search" defaultValue={search} placeholder="Поиск..." className="border border-gray-300 rounded px-3 py-2 flex-1 min-w-[200px]" />
        <button type="submit" className="bg-gray-900 text-white px-4 py-2 rounded">Найти</button>
      </form>
      <div className="flex flex-wrap items-center gap-2 mb-6 text-sm">
        <span className="text-gray-500">Сортировка:</span>
        <button type="button" onClick={() => setSort('name', sortBy === 'name' && sortDir === 'asc' ? 'desc' : 'asc')} className={sortBy === 'name' ? 'font-medium text-gray-900' : 'text-gray-600 hover:text-gray-900'}>Название {sortBy === 'name' && (sortDir === 'asc' ? '↑' : '↓')}</button>
        <button type="button" onClick={() => setSort('price_per_box', sortBy === 'price_per_box' && sortDir === 'asc' ? 'desc' : 'asc')} className={sortBy === 'price_per_box' ? 'font-medium text-gray-900' : 'text-gray-600 hover:text-gray-900'}>Цена {sortBy === 'price_per_box' && (sortDir === 'asc' ? '↑' : '↓')}</button>
      </div>

      <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        {list.length ? list.map((product) => (
          <Link key={product.id} to={`/product/${product.slug}`} className="border border-gray-200 rounded-lg overflow-hidden hover:shadow-lg flex flex-col">
            {product.images?.length > 0 ? (
              <img src={product.images[0]} alt={product.name} className="w-full h-48 object-cover" />
            ) : (
              <div className="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-400">Нет фото</div>
            )}
            <div className="p-4 flex-1 flex flex-col">
              <h2 className="font-semibold">{product.name}</h2>
              {product.sku && <p className="text-sm text-gray-500">{product.sku}</p>}
              <p className="mt-2 text-gray-700">{Number(product.price_per_box).toLocaleString('ru-KZ')} ₸ / коробка</p>
              <p className="text-sm text-gray-500 mt-1">{product.units_per_box} шт/кор</p>
            </div>
          </Link>
        )) : (
          <p className="col-span-full text-gray-500">Товаров не найдено.</p>
        )}
      </div>
    </>
  );
}
