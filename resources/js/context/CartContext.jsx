import React, { createContext, useContext, useState, useEffect } from 'react';
import { getProducts } from '../store';

const CART_KEY = 'jobykz_cart';

function loadCart() {
  try {
    const s = localStorage.getItem(CART_KEY);
    if (s) return JSON.parse(s);
  } catch (_) {}
  return {};
}

function saveCart(cart) {
  try {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  } catch (_) {}
}

function boxVolume(p) {
  if (!p.box_length_cm || !p.box_width_cm || !p.box_height_cm) return 0;
  return (p.box_length_cm * p.box_width_cm * p.box_height_cm) / 1_000_000;
}

function computePayload(cart) {
  const products = getProducts();
  const items = [];
  let totalBoxes = 0, totalUnits = 0, totalWeight = 0, totalVolume = 0, subtotal = 0;
  for (const [pid, boxes] of Object.entries(cart)) {
    if (boxes < 1) continue;
    const product = products.find(p => p.id === Number(pid));
    if (!product || !product.is_active) continue;
    const vol = boxVolume(product);
    const totalU = product.units_per_box * boxes;
    const totalW = (product.box_weight_kg || 0) * boxes;
    const totalV = vol * boxes;
    const lineTotal = product.price_per_box * boxes;
    items.push({
      product_id: product.id,
      product: { id: product.id, name: product.name, slug: product.slug, price_per_box: product.price_per_box, units_per_box: product.units_per_box },
      boxes,
      total_units: totalU,
      total_weight_kg: totalW,
      total_volume_m3: totalV,
      line_total: lineTotal,
    });
    totalBoxes += boxes;
    totalUnits += totalU;
    totalWeight += totalW;
    totalVolume += totalV;
    subtotal += lineTotal;
  }
  return {
    items,
    totals: {
      total_boxes: totalBoxes,
      total_units: totalUnits,
      total_weight_kg: Math.round(totalWeight * 100) / 100,
      total_weight_tonnes: Math.round((totalWeight / 1000) * 1000) / 1000,
      total_volume_m3: Math.round(totalVolume * 1e6) / 1e6,
      subtotal: Math.round(subtotal * 100) / 100,
    },
    cart_box_count: totalBoxes,
  };
}

const CartContext = createContext(null);

export function CartProvider({ children }) {
  const [cart, setCart] = useState(loadCart);

  useEffect(() => {
    saveCart(cart);
  }, [cart]);

  const payload = computePayload(cart);

  const add = (productId, boxes = 1) => {
    setCart(prev => ({ ...prev, [productId]: (prev[productId] || 0) + boxes }));
  };

  const update = (productId, boxes) => {
    setCart(prev => {
      const next = { ...prev };
      if (boxes < 1) delete next[productId];
      else next[productId] = boxes;
      return next;
    });
  };

  const remove = (productId) => {
    setCart(prev => {
      const next = { ...prev };
      delete next[productId];
      return next;
    });
  };

  const clear = () => setCart({});

  const value = { ...payload, add, update, remove, clear };

  return <CartContext.Provider value={value}>{children}</CartContext.Provider>;
}

export function useCart() {
  const ctx = useContext(CartContext);
  if (!ctx) throw new Error('useCart must be used inside CartProvider');
  return ctx;
}
