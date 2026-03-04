🍨 CREAM-DREAM – College Project Specification

Full Stack Ice Cream Café Website

1. 📌 Project Overview

Project Name: Cream-Dream
Type: Ice Cream Café Ordering Website
Level: College Academic Project
Frontend: Flutter
Backend: Node.js + Express
Database: MongoDB
Admin Panel: PHP
Authentication: Simple Session-Based (No JWT)

2. 🏗 Simplified System Architecture
Flutter App (Customer UI)
        |
        v
Node.js + Express Backend
        |
        v
MongoDB Database
        |
        v
PHP Admin Panel
3. 📂 Folder Structure
Backend
/server
  /models
  /controllers
  /routes
  server.js
  package.json
Flutter
/lib
  /screens
  /services
  /widgets
  main.dart
PHP Admin
/cream-dream-admin
  /products
  /orders
  index.php
  config.php
4. 📦 Database Collections
4.1 Users Collection
{
  "_id": ObjectId,
  "username": "string",
  "phone": "string",
  "email": "string"
}
4.2 Products Collection
{
  "_id": ObjectId,
  "name": "Vanilla Scoop",
  "category": "Scoops",
  "type": "Scoop",
  "flavour": "Vanilla",
  "price": 120,
  "actualPrice": 150,
  "offer": 20,
  "imageUrl": "string",
  "description": "string"
}
4.3 Cart Collection
{
  "_id": ObjectId,
  "userId": ObjectId,
  "productId": ObjectId,
  "quantity": 2
}
4.4 Address Collection
{
  "_id": ObjectId,
  "userId": ObjectId,
  "addressLine": "string",
  "city": "string",
  "state": "string",
  "pincode": "string"
}
4.5 Orders Collection
{
  "_id": ObjectId,
  "userId": ObjectId,
  "products": [],
  "totalAmount": 500,
  "deliveryAddress": {},
  "status": "Placed"
}
5. 🔐 Authentication (Simple)

No JWT required.

Login/Register Flow:

User enters:

Username

Phone

Email

Backend checks if user exists.

If exists → return user.

If not → create user.

Store userId in session (or return userId to Flutter).

API Routes:
POST /api/auth/register
POST /api/auth/login
GET  /api/user/:id
6. 🏠 Home Page Requirements

Must include:

Logo

Search Icon

About Us

Order Icon

Cart Icon

Profile Icon

Delivery Address Icon

Category Section

Ice Cream Images

Contact Us

7. 🔎 Search Feature
Endpoint:
GET /api/products/search?keyword=vanilla

Use simple MongoDB regex search.

8. 🛍 Order Page

Left Filter Panel:

Price Range

Type:

Cone

Scoop

Family Pack

Kulfi

Candy Ice Cream

Vegan

API:
GET /api/products?type=scoop&minPrice=50&maxPrice=200
9. 🛒 Cart Feature
APIs:
POST   /api/cart/add
GET    /api/cart/:userId
DELETE /api/cart/remove/:id

Cart page should show:

Product name

Quantity

Price

Total sum

10. 👤 Profile Page

Show:

Username

Mobile

Email

Contact Us

Settings

11. 📍 Delivery Address
APIs:
POST /api/address/add
GET  /api/address/:userId
DELETE /api/address/delete/:id

User can:

View saved address

Add new address

Save address

12. 🧁 Category System

Categories:

Gelato

Cookies & Cream

Cones

Scoops

Kulfi

Candy Ice Cream

Vegan

Flow:

Category → Flavour → Display Products

13. 📦 Product Detail Page

Must include:

Enlarged Image

Name

Price (₹)

Actual Price

Offer %

Quantity Selector

Add to Cart Button

Recommended Products

14. 📞 Contact Us Page

Display:

Phone:

9653617954

8745129632

Email:

creamdream@gmail.com

15. 🧑‍💼 About Us Page Content

Cream-Dream started in 2025 in Maharashtra, India.
Founded by Sumit Moolya.

Include:

Mission

Vision

Quality Commitment

Hygiene Standards

16. 🚀 Development Steps
Step 1: Setup Backend
npm init -y
npm install express mongoose cors body-parser

Create:

Models

Routes

Controllers

Step 2: Setup MongoDB

Database name:

cream_dream_db
Step 3: Setup Flutter
flutter create cream_dream_app

Add dependency:

http:
Step 4: Setup PHP Admin

Install XAMPP.

Place project inside:

htdocs/cream-dream-admin

Use PHP to:

Add products

Delete products

View orders

17. 📋 Cursor Development Instructions

When generating code:

Use MVC pattern

Keep code modular

Separate routes and controllers

Return JSON responses only

Do NOT generate HTML frontend

Flutter must handle all UI

Keep logic simple (college-level)

18. 🎯 Final Deliverable Should Allow

✅ User Registration/Login
✅ Product Browsing
✅ Category Filtering
✅ Search
✅ Add to Cart
✅ View Cart
✅ Manage Address
✅ Place Order
✅ Admin Manage Products