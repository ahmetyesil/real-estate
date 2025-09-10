# 🏠 Real Estate Platform

Modern emlak (real estate) platform built with **Laravel** backend API and **Nuxt.js** frontend application. Features property listing, user authentication, admin panel, and responsive design with Tailwind CSS.

## 🚀 Features

- **Property Management**: Create, edit, delete and search property listings
- **User Authentication**: Register, login with Laravel Sanctum
- **Admin Panel**: Property approval system and user management
- **Advanced Search**: Filter by category, location, price range
- **Responsive Design**: Modern UI with Tailwind CSS and glass morphism effects
- **Image Upload**: Property image management
- **API Integration**: RESTful API with proper error handling

## 🛠 Tech Stack

### Backend
- **Laravel 12** (PHP 8.2+)
- **Laravel Sanctum** (API Authentication)
- **SQLite** Database (default)
- **Laravel Seeder** (Sample data)

### Frontend
- **Nuxt.js 4** (Vue 3)
- **Tailwind CSS** (Styling)
- **Pinia** (State Management)
- **Axios** (HTTP Client)

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.2** or higher
- **Composer** (PHP package manager)
- **Node.js 18+** and **npm** (or yarn)
- **Git**

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
git clone <your-repository-url>
cd real-estate
```

### 2. Backend Setup (Laravel API)

Navigate to the backend directory:

```bash
cd backend
```

#### Install PHP Dependencies

```bash
composer install
```

#### Environment Configuration

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### Database Setup

The project uses SQLite by default. Create and setup the database:

```bash
# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed
```

This will create:
- **Admin User**: `admin@emlak.com` / `password123`
- **Regular User**: `user@emlak.com` / `password123`
- Sample property categories and listings

#### Start Backend Server

```bash
php artisan serve
```

The Laravel API will be available at: `http://127.0.0.1:8000`

### 3. Frontend Setup (Nuxt.js)

Open a new terminal and navigate to the frontend directory:

```bash
cd frontend
```

#### Install Node Dependencies

```bash
npm install
```

#### Start Development Server

```bash
npm run dev
```

The Nuxt.js application will be available at: `http://localhost:3000`

## 🔗 API Endpoints

### Authentication
- `POST /api/auth/register` - User registration
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `GET /api/auth/user` - Get authenticated user

### Properties
- `GET /api/properties` - List all approved properties (public)
- `POST /api/properties` - Create new property (authenticated)
- `GET /api/properties/{id}` - Get single property
- `PUT /api/properties/{id}` - Update property (owner/admin)
- `DELETE /api/properties/{id}` - Delete property (owner/admin)
- `GET /api/my-properties` - Get user's properties (authenticated)

### Admin
- `GET /api/admin/properties` - List all properties (admin)
- `PATCH /api/admin/properties/{id}/approval` - Approve/reject property (admin)

### Categories
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}` - Get single category
- `GET /api/categories/{id}/subcategories` - Get subcategories

## ⚙️ Configuration

### Backend Configuration (.env)

Key settings in `/backend/.env`:

```env
APP_NAME=Laravel
APP_URL=http://localhost:8000

# Database (SQLite is default)
DB_CONNECTION=sqlite

# For MySQL (optional)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=real_estate
# DB_USERNAME=root
# DB_PASSWORD=
```

### Frontend Configuration

API endpoint in `/frontend/nuxt.config.ts`:

```typescript
runtimeConfig: {
  public: {
    apiUrl: 'http://127.0.0.1:8000/api'
  }
}
```

## 📱 Usage

### For Users
1. **Browse Properties**: Visit homepage to see property listings
2. **Register/Login**: Create account or login to manage properties
3. **Create Property**: Use "Yeni İlan Ekle" to create listings
4. **Manage Properties**: View and edit your properties in Dashboard

### For Admins
1. **Login**: Use admin credentials (`admin@emlak.com`)
2. **Admin Panel**: Access `/admin` for property management
3. **Approve Properties**: Review and approve/reject user submissions

## 🔍 Search Features

- **Category Filter**: Filter by property type (Konut, İş Yeri, Arsa)
- **Subcategory Filter**: Further filter by specific type
- **Location Search**: Search by city or district name
- **Combined Search**: Use multiple filters together

## 🛠 Development Commands

### Backend Commands

```bash
# Run migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Fresh migration with seeding
php artisan migrate:fresh --seed

# Clear caches
php artisan cache:clear
php artisan config:clear

# Run tests
php artisan test
```

### Frontend Commands

```bash
# Development server
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview

# Generate static files
npm run generate
```

## 📂 Project Structure

```
real-estate/
├── backend/                 # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/ # API Controllers
│   │   ├── Models/          # Eloquent Models
│   │   └── ...
│   ├── database/
│   │   ├── migrations/      # Database migrations
│   │   └── seeders/         # Database seeders
│   └── routes/api.php       # API routes
├── frontend/               # Nuxt.js Application
│   ├── app/
│   │   ├── pages/          # Vue pages/routes
│   │   └── assets/css/     # Tailwind CSS
│   ├── components/         # Vue components
│   └── stores/            # Pinia stores
└── README.md              # This file
```

## 🔧 Troubleshooting

### Common Issues

#### Backend Issues

**1. Database Connection Error**
```bash
# Make sure database file exists
touch database/database.sqlite
php artisan migrate
```

**2. Permission Errors**
```bash
# Fix storage permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

**3. API Key Missing**
```bash
php artisan key:generate
```

#### Frontend Issues

**1. API Connection Error**
- Ensure backend server is running on `http://127.0.0.1:8000`
- Check `apiUrl` in `nuxt.config.ts`

**2. Build Errors**
```bash
# Clear node modules and reinstall
rm -rf node_modules package-lock.json
npm install
```

**3. Port Already in Use**
```bash
# Use different port
npm run dev -- --port 3001
```

### Development Tips

1. **CORS Issues**: Ensure Laravel API allows frontend domain
2. **Image Uploads**: Check `storage/app/public` is linked: `php artisan storage:link`
3. **Database Reset**: Use `php artisan migrate:fresh --seed` to reset data
4. **API Testing**: Use tools like Postman to test API endpoints

## 🌐 Production Deployment

### Backend (Laravel)
1. Set `APP_ENV=production` in `.env`
2. Configure proper database (MySQL/PostgreSQL)
3. Set up web server (Apache/Nginx)
4. Run `composer install --optimize-autoloader --no-dev`
5. Run `php artisan config:cache`

### Frontend (Nuxt.js)
1. Update API URL in production config
2. Run `npm run build`
3. Deploy to static hosting or server
4. Configure proper domain and SSL

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

## 👥 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## 📞 Support

For support and questions:
- Create an issue in the repository
- Email: info@emlaksitesi.com

---

**Happy Coding! 🎉**