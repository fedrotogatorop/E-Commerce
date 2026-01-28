# User Guide - FedTech AI E-Commerce Platform

Welcome to **FedTech AI**, your advanced e-commerce platform powered by neural decision engines (and Laravel!).

## 🚀 Getting Started

### 1. Accessing the Website

- **Public URL**: [http://127.0.0.1:8000](http://127.0.0.1:8000)
- The site is live on your local server.

### 2. Default Credentials

If you've run the database seeders, you can use these accounts:

- **Admin**: `admin@admin.com` / `password`
- **Customer**: `customer@demo.com` / `password`

### 3. Key Features

#### 🛍️ Smart Shop

- Go to the **Shop** page to browse products.
- View details, select variants (color/size), and add to cart.
- **AI Recommendation**: The shop uses a mock AI engine to suggest products.

#### 🤖 AI Chatbot

- Click the floating **AI Icon** in the bottom right corner.
- Ask questions like:
    - "Recommend me a laptop"
    - "Help me decide"
    - "Best deals"
- The AI will simulate intelligent responses.

#### 🛒 Checkout & Payments

- Add items to your cart.
- Go to **Checkout**.
- Payment Integration:
    - **Midtrans**: If configured in `.env`, you can pay with test credit cards.
    - **Mock Payment**: If not configured, it simulates a successful transaction.

#### 🔐 Authentication

- **Google Login**: One-click sign-in (requires `.env` setup).
- **Email/Password**: Standard secure login.

### 4. Admin Features (Coming Soon)

- As an admin, you will be able to manage:
    - Products & Categories
    - Orders & Shipments
    - AI Settings

---

## 🛠️ Configuration Checklist

To make all features work 100%, ensure your `.env` file is set up:

1.  **Google Login**:
    `GOOGLE_CLIENT_ID` & `GOOGLE_CLIENT_SECRET` (from Google Cloud Console)

2.  **Midtrans Payments**:
    `MIDTRANS_SERVER_KEY` & `MIDTRANS_CLIENT_KEY` (from Midtrans Dashboard)

---

## ⚠️ Troubleshooting

**Database Issues?**
If you see missing products or login errors, reset the database (Warning: Deletes all data):

```bash
php artisan migrate:fresh --seed
```

**Style/CSS Issues?**
If the design looks broken, recompile the assets:

```bash
npm run build
```
