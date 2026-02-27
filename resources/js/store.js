import { categories as defaultCategories, products as defaultProducts, settings as defaultSettings } from './data';

const KEY_CATEGORIES = 'jobykz_categories';
const KEY_PRODUCTS = 'jobykz_products';
const KEY_SETTINGS = 'jobykz_settings';
const KEY_ADMIN = 'jobykz_admin';

export function getCategories() {
  try {
    const s = localStorage.getItem(KEY_CATEGORIES);
    if (s) return JSON.parse(s);
  } catch (_) {}
  return defaultCategories.map(c => ({ ...c }));
}

export function setCategories(cats) {
  localStorage.setItem(KEY_CATEGORIES, JSON.stringify(cats));
}

export function getProducts() {
  try {
    const s = localStorage.getItem(KEY_PRODUCTS);
    if (s) return JSON.parse(s);
  } catch (_) {}
  return defaultProducts.map(p => ({ ...p }));
}

export function setProducts(prods) {
  localStorage.setItem(KEY_PRODUCTS, JSON.stringify(prods));
}

export function getSettings() {
  try {
    const s = localStorage.getItem(KEY_SETTINGS);
    if (s) return { ...defaultSettings, ...JSON.parse(s) };
  } catch (_) {}
  return { ...defaultSettings };
}

export function setSettings(settings) {
  localStorage.setItem(KEY_SETTINGS, JSON.stringify(settings));
}

export function getAdminAuth() {
  try {
    const s = localStorage.getItem(KEY_ADMIN);
    if (s) return JSON.parse(s);
  } catch (_) {}
  return null;
}

export function setAdminAuth(data) {
  if (data) localStorage.setItem(KEY_ADMIN, JSON.stringify(data));
  else localStorage.removeItem(KEY_ADMIN);
}

export const RESET_SECRET = 'jobykz_reset_2024';

export function seedDefaults() {
  if (!localStorage.getItem(KEY_CATEGORIES)) setCategories(defaultCategories.map(c => ({ ...c })));
  if (!localStorage.getItem(KEY_PRODUCTS)) setProducts(defaultProducts.map(p => ({ ...p })));
}

function boxVolume(p) {
  if (!p.box_length_cm || !p.box_width_cm || !p.box_height_cm) return 0;
  return (p.box_length_cm * p.box_width_cm * p.box_height_cm) / 1_000_000;
}

export function getCategoriesWithCount() {
  const categories = getCategories();
  const products = getProducts();
  return categories.map(c => ({
    ...c,
    products_count: products.filter(p => p.category_id === c.id).length,
  }));
}

export function getProductBySlug(slug) {
  const products = getProducts();
  const p = products.find(x => x.slug === slug && x.is_active);
  if (!p) return null;
  return { ...p, box_volume_m3: boxVolume(p) };
}

export function getCatalog(filters = {}) {
  const { categorySlug, search, sortBy = 'name', sortDir = 'asc' } = filters;
  const categories = getCategories();
  const products = getProducts();
  let list = products.filter(p => p.is_active);
  if (categorySlug) list = list.filter(p => categories.find(c => c.slug === categorySlug)?.id === p.category_id);
  if (search) {
    const s = search.toLowerCase();
    list = list.filter(p => (p.name && p.name.toLowerCase().includes(s)) || (p.sku && p.sku.toLowerCase().includes(s)));
  }
  list = [...list].sort((a, b) => {
    let va = a[sortBy] ?? a.name;
    let vb = b[sortBy] ?? b.name;
    if (sortBy === 'price_per_box') { va = Number(va); vb = Number(vb); }
    if (typeof va === 'string') { va = va.toLowerCase(); vb = (vb || '').toLowerCase(); }
    const cmp = va < vb ? -1 : va > vb ? 1 : 0;
    return sortDir === 'asc' ? cmp : -cmp;
  });
  return list;
}
