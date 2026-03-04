# 🍨 Cream-Dream – College Project

Full stack Ice Cream Café ordering system: **Web app** (customer UI) + **Node.js/Express** (API) + **MongoDB** + **PHP** (admin panel).

---

## Quick Start

### 1. MongoDB
- Install and start MongoDB locally, or use MongoDB Atlas.
- Database name: `cream_dream_db`.

### 2. Backend + Web App (Node.js)
```bash
cd server
npm install
npm start
```
- Server runs at **http://localhost:5000**
- Open **http://localhost:5000** in your browser for the customer web app.
- Set `MONGODB_URI` if not using local MongoDB (e.g. Atlas connection string).

### 3. PHP Admin Panel
- Install XAMPP (or any PHP + web server).
- Copy the `cream-dream-admin` folder to `htdocs/cream-dream-admin`.
- In `cream-dream-admin/config.php`, set `API_BASE` to your Node API: `http://localhost:5000/api`.
- Open **http://localhost/cream-dream-admin/** in the browser.

---

## Project Structure

| Folder / File        | Purpose |
|----------------------|--------|
| `server/`            | Node.js + Express API, serves `web/` and MongoDB |
| `web/`               | Customer web app (HTML, CSS, JS) |
| `cream-dream-admin/` | PHP admin: add/delete products, view orders |

---

## API Summary

- **Auth:** `POST /api/auth/register`, `POST /api/auth/login`, `GET /api/auth/user/:id`
- **Products:** `GET /api/products`, `GET /api/products/search?keyword=`, `GET /api/products/:id`, `POST /api/products` (admin), `DELETE /api/products/:id` (admin)
- **Cart:** `POST /api/cart/add`, `GET /api/cart/:userId`, `DELETE /api/cart/remove/:id`
- **Address:** `POST /api/address/add`, `GET /api/address/:userId`, `DELETE /api/address/delete/:id`
- **Orders:** `POST /api/orders/place`, `GET /api/orders/user/:userId`, `GET /api/orders` (admin)

---

## Deliverables Checklist

- [x] User registration / login  
- [x] Product browsing & category filtering  
- [x] Search  
- [x] Add to cart & view cart  
- [x] Manage delivery address  
- [x] Place order  
- [x] Admin: add/delete products, view orders  
