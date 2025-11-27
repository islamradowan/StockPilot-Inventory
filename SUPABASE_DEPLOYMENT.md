# StockPilot - Supabase Deployment Guide

## 🗄️ Step 1: Setup Supabase Database

### 1. Create Supabase Project

1. Go to [supabase.com](https://supabase.com)
2. Sign in and click **"New Project"**
3. Fill in details:
   - **Name**: `stockpilot-db`
   - **Database Password**: Choose a strong password (save it!)
   - **Region**: Choose closest to your location
4. Click **"Create new project"**

### 2. Get Database Credentials

1. Go to **Settings** > **Database**
2. Scroll down to **Connection string**
3. Select **"URI"** tab
4. Copy the connection string (looks like):
   ```
   postgresql://postgres:[YOUR-PASSWORD]@db.xxxxx.supabase.co:5432/postgres
   ```

### 3. Parse the Connection Details

From the URI, extract:

- **Host**: `db.xxxxx.supabase.co`
- **Port**: `5432`
- **Database**: `postgres`
- **Username**: `postgres`
- **Password**: Your password

---

## 🔧 Step 2: Update Laravel for PostgreSQL

### Update .env Configuration

```env
DB_CONNECTION=pgsql
DB_HOST=db.xxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your_supabase_password
```

### Install PostgreSQL Driver (if needed)

If you get errors, ensure PHP PostgreSQL extension is installed:

**Windows (XAMPP/WAMP):**

1. Open `php.ini`
2. Uncomment (remove `;`): `;extension=pdo_pgsql` and `;extension=pgsql`
3. Restart server

**Railway Deployment** (automatically includes PostgreSQL support)

---

## 🚀 Step 3: Deploy Backend to Railway

### Environment Variables for Railway

```env
APP_NAME=StockPilot
APP_ENV=production
APP_KEY=base64:GENERATE_THIS_LATER
APP_DEBUG=false
APP_URL=https://your-app.railway.app

# PostgreSQL (Supabase)
DB_CONNECTION=pgsql
DB_HOST=db.xxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=your_supabase_password

# Session & Security
SESSION_DRIVER=cookie
SESSION_DOMAIN=null
SESSION_SECURE_COOKIE=true

# CORS & Sanctum
SANCTUM_STATEFUL_DOMAINS=your-frontend.vercel.app
CORS_ALLOWED_ORIGINS=https://your-frontend.vercel.app
```

### Deploy Steps

1. **Sign up at Railway**: [railway.app](https://railway.app)
2. **New Project** > **Deploy from GitHub**
3. Select your repository
4. **Settings**:
   - Root Directory: `/backend`
   - Add all environment variables above
5. **Generate APP_KEY**:
   - After first deploy, run: `php artisan key:generate --show`
   - Update APP_KEY in variables
6. **Run Migrations**:
   - Railway CLI: `railway run php artisan migrate:fresh --seed`
   - Or add to deploy command

---

## 🎨 Step 4: Deploy Frontend to Vercel

### Configuration

1. **Sign up at Vercel**: [vercel.com](https://vercel.com)
2. **Import Project** from GitHub
3. **Settings**:
   - Framework: **Vite**
   - Root: `frontend`
   - Build: `npm run build`
   - Output: `dist`
4. **Environment Variables**:
   ```env
   VITE_API_URL=https://your-backend.railway.app
   ```
5. **Deploy**

---

## 🔄 Step 5: Run Migrations on Supabase

### Option 1: Railway CLI

```bash
railway login
railway link
railway run php artisan migrate:fresh --seed
```

### Option 2: Direct Connection from Local

Update your local `.env` with Supabase credentials:

```bash
php artisan migrate:fresh --seed
```

---

## ✅ Verify Supabase Connection

### Check Tables in Supabase Dashboard

1. Go to **Table Editor** in Supabase
2. You should see tables:
   - users
   - categories
   - suppliers
   - products
   - stock_transactions
   - personal_access_tokens

### Test Connection Locally

```bash
php artisan tinker
```

```php
DB::connection()->getPdo();
// Should return PDO object without errors

User::count();
// Should return number of users
```

---

## 🐛 Common Issues & Solutions

### Issue: Connection Refused

**Solution**: Make sure you're using the correct Supabase host and password

### Issue: SSL Required

**Solution**: Add to `.env`:

```env
DB_SSLMODE=require
```

### Issue: Migration Fails

**Solution**: Supabase uses PostgreSQL, ensure migrations are compatible

- Change `DB::raw('price * quantity')` if needed
- PostgreSQL uses different syntax for some queries

---

## 💡 Supabase Advantages

✅ **PostgreSQL** - More features than MySQL  
✅ **Free Tier** - 500MB database, unlimited API requests  
✅ **Real-time** - Built-in real-time subscriptions  
✅ **Auto-scaling** - Scales automatically  
✅ **Backup** - Auto daily backups

---

## 📊 Monitor Your Database

### Supabase Dashboard

- **Table Editor**: View/edit data directly
- **SQL Editor**: Run custom queries
- **Database**: Monitor connections, performance
- **Logs**: View query logs

---

## 🔐 Security Best Practices

1. **Use Row Level Security (RLS)** in Supabase
2. **Enable SSL** for production
3. **Restrict IP** if needed (Supabase Pro feature)
4. **Regular Backups** - Enable in Supabase settings

---

## 🎉 You're Done!

Your StockPilot is now running with:

- 🗄️ **Supabase** (PostgreSQL database)
- 🚂 **Railway** (Laravel backend)
- ⚡ **Vercel** (Vue.js frontend)

**Total Cost**: $0/month 🎊
