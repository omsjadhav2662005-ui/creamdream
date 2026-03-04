const API_BASE = window.location.origin + '/api';

function getStoredUser() {
  try {
    const u = localStorage.getItem('creamdream_user');
    return u ? JSON.parse(u) : null;
  } catch (_) {
    return null;
  }
}

function setStoredUser(user) {
  if (user) localStorage.setItem('creamdream_user', JSON.stringify(user));
  else localStorage.removeItem('creamdream_user');
}

function getUserId() {
  const u = getStoredUser();
  return u ? (u._id || u.id) : null;
}

function requireAuth() {
  if (!getUserId()) {
    window.location.href = '/';
    return false;
  }
  return true;
}

async function api(path, options = {}) {
  const url = path.startsWith('http') ? path : API_BASE + path;
  const res = await fetch(url, {
    ...options,
    headers: { 'Content-Type': 'application/json', ...options.headers },
  });
  const text = await res.text();
  let data;
  try {
    data = text ? JSON.parse(text) : null;
  } catch (_) {
    data = null;
  }
  if (!res.ok) throw new Error(data?.error || res.statusText || 'Request failed');
  return data;
}

const apiGet = (path) => api(path, { method: 'GET' });
const apiPost = (path, body) => api(path, { method: 'POST', body: JSON.stringify(body) });
const apiDelete = (path) => api(path, { method: 'DELETE' });

async function register(username, phone, email) {
  return apiPost('/auth/register', { username, phone, email });
}

async function login(username, phone, email) {
  return apiPost('/auth/login', { username, phone, email });
}

async function getProducts(params = {}) {
  const q = new URLSearchParams(params).toString();
  return apiGet('/products' + (q ? '?' + q : ''));
}

async function searchProducts(keyword) {
  return apiGet('/products/search?keyword=' + encodeURIComponent(keyword || ''));
}

async function getProduct(id) {
  return apiGet('/products/' + id);
}

async function getCart(userId) {
  return apiGet('/cart/' + userId);
}

async function addToCart(userId, productId, quantity = 1) {
  return apiPost('/cart/add', { userId, productId, quantity });
}

async function removeFromCart(cartItemId) {
  return apiDelete('/cart/remove/' + cartItemId);
}

async function getAddresses(userId) {
  return apiGet('/address/' + userId);
}

async function addAddress(userId, addressLine, city, state, pincode) {
  return apiPost('/address/add', { userId, addressLine, city, state, pincode });
}

async function deleteAddress(addressId) {
  return apiDelete('/address/delete/' + addressId);
}

async function placeOrder(userId, deliveryAddress) {
  return apiPost('/orders/place', { userId, deliveryAddress });
}
