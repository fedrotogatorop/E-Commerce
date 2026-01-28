# FedTech AI - API Configuration Guide

## Google OAuth Setup

### Step 1: Create Google Cloud Project

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Go to **APIs & Services** → **Credentials**
4. Click **Create Credentials** → **OAuth client ID**
5. Select **Web application**
6. Add authorized redirect URI: `http://127.0.0.1:8000/auth/google/callback`

### Step 2: Enable Google+ API

1. Go to **APIs & Services** → **Library**
2. Search for "Google+ API" and enable it

### Step 3: Add to .env file

```env
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback
```

---

## Midtrans Payment Gateway Setup

### Step 1: Create Midtrans Account

1. Go to [Midtrans Dashboard](https://dashboard.midtrans.com/)
2. Register for a sandbox account (for testing)
3. Or use production account for live payments

### Step 2: Get API Keys

1. Go to **Settings** → **Access Keys**
2. Copy your **Server Key** and **Client Key**

### Step 3: Configure Webhooks

1. Go to **Settings** → **Payment**
2. Set **Payment Notification URL** to: `https://yourdomain.com/midtrans/notification`

### Step 4: Add to .env file

```env
# For Sandbox/Testing
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false

# For Production
# MIDTRANS_SERVER_KEY=Mid-server-xxxxxxxxxx
# MIDTRANS_CLIENT_KEY=Mid-client-xxxxxxxxxx
# MIDTRANS_IS_PRODUCTION=true
```

---

## Full .env Configuration

Add these lines to your `.env` file:

```env
# =============================================
# GOOGLE OAUTH
# =============================================
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://127.0.0.1:8000/auth/google/callback

# =============================================
# MIDTRANS PAYMENT GATEWAY
# =============================================
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxxxxx
MIDTRANS_IS_PRODUCTION=false
```

---

## Required Packages

Run this command to install required packages:

```bash
composer require laravel/socialite midtrans/midtrans-php
```

---

## Database Migration

Run migrations to add required fields:

```bash
php artisan migrate
```

This will add:

- `google_id` and `avatar` columns to users table
- `snap_token`, `payment_method`, `payment_status`, `paid_at` to orders table

---

## Testing

### Test Google Login

1. Visit `/login` or `/register`
2. Click "Continue with Google"
3. Select your Google account
4. You should be redirected to dashboard

### Test Midtrans Payment

1. Add items to cart
2. Proceed to checkout
3. Complete payment using Midtrans test cards

#### Test Card Numbers (Sandbox)

- **Visa**: 4811 1111 1111 1114
- **Mastercard**: 5211 1111 1111 1117
- **CVV**: Any 3 digits
- **Expiry**: Any future date
