# 📦 StockPilot - Modern Inventory Management System

<div align="center">
  <h3>A beautiful, full-featured inventory management system built with Laravel & Vue.js</h3>
  
  ![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
  ![Vue.js](https://img.shields.io/badge/Vue.js-3-4FC08D?style=for-the-badge&logo=vue.js&logoColor=white)
  ![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-3-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)
  ![License](https://img.shields.io/badge/License-MIT-yellow?style=for-the-badge)
</div>

---

## ✨ Features

### 📊 Dashboard

- **Real-time Statistics** - Total inventory value, product count, low stock alerts
- **Interactive Charts** - Visualize transaction activity with Chart.js
- **Top Products Widget** - See your best-selling items at a glance
- **Low Stock Alerts** - Immediate notifications for products running low

### 📦 Product Management

- **Full CRUD Operations** - Create, Read, Update, Delete products
- **Advanced Search & Filters** - Search by name/SKU, filter by category, supplier, stock status
- **Stock Adjustments** - Easy stock in/out tracking
- **CSV Export** - Export filtered product data for analysis
- **Category Organization** - Organize products into custom categories

### 🏢 Supplier Management

- **Supplier Database** - Store complete supplier information
- **Contact Management** - Track contact persons, emails, phones, addresses
- **Product Linking** - Associate products with their suppliers

### 👤 User Features

- **Profile Management** - Update name, email, password
- **Secure Authentication** - Laravel Sanctum SPA authentication
- **Session Management** - Secure cookie-based sessions

### 🎨 Modern UI/UX

- **Glassmorphism Design** - Frosted glass effects and backdrop blur
- **Gradient Accents** - Vibrant blue/indigo color scheme
- **Smooth Animations** - Micro-interactions for better UX
- **Responsive Layout** - Works on desktop, tablet, and mobile
- **Dark Mode Ready** - Prepared for dark theme implementation

---

## 🛠️ Tech Stack

### Backend

- **Framework**: Laravel 11
- **Authentication**: Laravel Sanctum
- **Database**: MySQL
- **ORM**: Eloquent
- **API**: RESTful API

### Frontend

- **Framework**: Vue.js 3 (Composition API)
- **Build Tool**: Vite
- **Routing**: Vue Router 4
- **State Management**: Pinia
- **HTTP Client**: Axios
- **Styling**: Tailwind CSS 3
- **Charts**: Chart.js + vue-chartjs

---

## 🚀 Quick Start

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL

### Installation

1. **Clone the repository**

```bash
git clone https://github.com/YOUR_USERNAME/StockPilot-Inventory.git
cd StockPilot-Inventory
```

2. **Backend Setup**

```bash
cd backend

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=stockpilot
DB_USERNAME=root
DB_PASSWORD=

# Run migrations and seeders
php artisan migrate:fresh --seed

# Start server
php artisan serve
```

3. **Frontend Setup**

```bash
cd ../frontend

# Install dependencies
npm install

# Start development server
npm run dev
```

4. **Access the application**

- Frontend: http://localhost:5173
- Backend API: http://localhost:8000
- **Default Login**: `admin@stockpilot.com` / `password`

---

## 📸 Screenshots

<!-- Add your screenshots here -->

_Coming soon_

---

## 📁 Project Structure

```
StockPilot-Inventory/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   └── Models/
│   ├── routes/
│   │   └── api.php
│   └── database/
│       ├── migrations/
│       ├── seeders/
│       └── factories/
│
└── frontend/               # Vue.js SPA
    ├── src/
    │   ├── components/     # Reusable components
    │   ├── views/          # Page components
    │   ├── stores/         # Pinia stores
    │   ├── router/         # Vue Router config
    │   └── axios.js        # API client
    └── public/
```

---

## 🔑 Key Features Explained

### Advanced Search & Filtering

Search products by name or SKU with real-time debounced search. Filter by:

- Category
- Supplier
- Stock Status (All/Low Stock/Out of Stock)

### CSV Export

Export your filtered product data to CSV for:

- Inventory reports
- Data analysis
- Backup purposes

### Stock Management

- Track stock transactions (IN/OUT)
- Set minimum stock levels
- Automatic low stock alerts
- Historical transaction log

### Modern Dashboard

- 5 key metric cards with gradient backgrounds
- Interactive transaction chart
- Top 5 products by stock quantity
- Recent transactions feed
- Low stock items widget

---

## 🌐 Deployment

Deploy for **FREE** using:

- **Backend**: Railway.app
- **Database**: PlanetScale
- **Frontend**: Vercel

See [DEPLOYMENT.md](./DEPLOYMENT.md) for detailed instructions.

---

## 🔐 Security Features

- ✅ CSRF Protection
- ✅ XSS Prevention
- ✅ SQL Injection Prevention (Eloquent ORM)
- ✅ Secure Password Hashing (bcrypt)
- ✅ API Authentication (Sanctum)
- ✅ Input Validation
- ✅ Secure Session Management

---

## 🎯 Use Cases

Perfect for:

- 📦 Small to medium businesses
- 🏪 Retail stores
- 🏭 Warehouse management
- 📊 E-commerce inventory tracking
- 🎓 Educational projects
- 💼 Portfolio demonstrations

---

## 🗺️ Roadmap

- [ ] Product Images Upload
- [ ] Barcode Generation & Scanning
- [ ] Purchase Orders Module
- [ ] Sales & Invoicing
- [ ] Multi-warehouse Support
- [ ] User Roles & Permissions
- [ ] Email Notifications
- [ ] PDF Report Generation
- [ ] Dark Mode
- [ ] Mobile App (React Native)

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

**Your Name**

- GitHub: [@YOUR_USERNAME](https://github.com/YOUR_USERNAME)
- LinkedIn: [Your LinkedIn](https://linkedin.com/in/YOUR_PROFILE)

---

## 🙏 Acknowledgments

- Laravel Framework
- Vue.js Community
- Tailwind CSS
- Chart.js
- All open-source contributors

---

## ⭐ Show Your Support

Give a ⭐️ if this project helped you!

---

<div align="center">
  <p>Made with ❤️ and ☕</p>
  <p>© 2025 StockPilot. All rights reserved.</p>
</div>
