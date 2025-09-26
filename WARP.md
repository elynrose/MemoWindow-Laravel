# MemoWindow-Laravel WARP Documentation

## Project Overview

**MemoWindow** is a Laravel-based web application that transforms precious voice recordings of loved ones into beautiful waveform art. The app allows users to upload audio files, generate artistic waveform visualizations, create shareable QR codes, and order physical prints of their memories.

### Core Features
- 🎵 **Voice Recording Processing**: Upload and process audio files into waveform visualizations
- 🎨 **Waveform Art Generation**: Transform audio into beautiful, customizable waveform images
- 🔐 **Firebase Authentication**: Secure user authentication with Google OAuth and email/password
- 📱 **QR Code Generation**: Create scannable codes for easy memory sharing
- 🛒 **E-commerce Integration**: Order physical prints with Stripe payment processing
- 👥 **User Management**: Subscription plans, affiliate tracking, and user profiles
- 📊 **Analytics**: Track memory plays, user engagement, and order analytics

---

## Technology Stack

### Backend (Laravel 12)
- **Framework**: Laravel 12 with PHP 8.2+
- **Database**: SQLite (development), MySQL (production ready)
- **Authentication**: Laravel Breeze + Firebase Auth integration
- **Image Processing**: Intervention Image v3.11
- **Payments**: Stripe PHP SDK v17.6
- **QR Codes**: Endroid QR Code v6.0
- **Permissions**: Spatie Laravel Permission v6.21

### Frontend
- **CSS Framework**: TailwindCSS v3.1+
- **JavaScript**: AlpineJS v3.4+ for reactive components
- **Build Tool**: Vite v7.0+ for asset bundling
- **Forms**: @tailwindcss/forms for enhanced form styling

### External Services
- **Firebase**: Authentication and file storage
- **Stripe**: Payment processing
- **Google OAuth**: Social authentication via Firebase

---

## Project Structure

```
MemoWindow-Laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php
│   │   │   └── ProfileController.php
│   │   ├── Middleware/
│   │   │   └── FirebaseAuth.php
│   │   └── Requests/
│   │       └── ProfileUpdateRequest.php
│   ├── Models/
│   │   ├── User.php           # User model with Firebase integration
│   │   ├── Memory.php         # Core memory model for audio/waveform data
│   │   ├── Order.php          # E-commerce orders
│   │   ├── Subscription.php   # User subscription plans
│   │   ├── Affiliate.php      # Affiliate tracking
│   │   └── PrintProduct.php   # Physical product catalog
│   ├── Services/
│   │   └── FirebaseAuthService.php  # Firebase token verification
│   └── View/Components/       # Blade components
├── database/
│   ├── migrations/           # Database schema definitions
│   └── seeders/             # Data seeders including subscriptions
├── resources/
│   ├── views/               # Blade templates
│   │   ├── dashboard.blade.php
│   │   └── auth/           # Authentication views
│   ├── css/                # TailwindCSS styles
│   └── js/                 # Frontend JavaScript
├── routes/
│   ├── web.php             # Web routes including Firebase auth
│   ├── auth.php            # Laravel Breeze auth routes
│   └── console.php         # Artisan commands
└── public/                 # Web server document root
```

---

## Database Schema

### Core Tables

#### `memories` - Voice Memory Storage
- **Primary Key**: `id`
- **Firebase Integration**: `firebase_uid` (indexed)
- **Content**: `title`, `original_name`, `audio_url`, `image_url`, `qr_url`
- **Sharing**: `unique_id`, `play_url`, `is_public`, `play_count`
- **Metadata**: JSON field for audio properties (duration, format, etc.)
- **Timestamps**: `created_at`, `updated_at`, `deleted_at` (soft deletes)

#### `users` - User Management
- **Authentication**: `firebase_uid`, `auth_provider`, `email`, `password`
- **Profile**: `name`, `avatar_url`, `email_verified_at`, `last_login_at`
- **Timestamps**: Standard Laravel user fields

#### `orders` - E-commerce Tracking
- **Relations**: Links to memories and users
- **Payment**: Stripe integration fields
- **Status**: Order lifecycle management

#### `subscriptions` - User Plans
- **Plans**: `plan_type`, `plan_name`, `max_audio_length_seconds`
- **Billing**: `status`, `current_period_start`, `current_period_end`

---

## Authentication Architecture

### Firebase Integration
- **Frontend**: Firebase Auth handles Google OAuth and email/password authentication
- **Backend**: `FirebaseAuthService` verifies ID tokens and manages user sessions
- **Middleware**: `FirebaseAuth` middleware protects API routes
- **User Creation**: Automatic user creation/linking with Firebase UID

### Routes
- **Web Auth**: Laravel Breeze for traditional web authentication
- **API Auth**: `/api/auth/firebase/*` endpoints for mobile/SPA integration
- **Public Access**: Memory playback via unique IDs (no auth required)

---

## Development Workflow

### Setup Commands
```bash
# Install dependencies
composer install
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Start development servers
composer run dev  # Runs Laravel server, queue, logs, and Vite
# OR individually:
php artisan serve
npm run dev
php artisan queue:listen
```

### Build Commands
```bash
# Frontend build
npm run build

# Laravel optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Testing
php artisan test
```

### Code Quality
```bash
# Code formatting
vendor/bin/pint

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

---

## Key Components

### Memory Model (`app/Models/Memory.php`)
- **Core Entity**: Represents user voice recordings with waveform art
- **Relationships**: Belongs to User (via Firebase UID), has many Orders
- **Scopes**: `public()`, `forUser()`
- **Features**: Play count tracking, duration formatting, unique ID generation
- **Route Binding**: Uses `unique_id` for public URLs

### FirebaseAuthService (`app/Services/FirebaseAuthService.php`)
- **Token Verification**: Decodes and validates Firebase ID tokens
- **User Management**: Finds/creates users, links Firebase UIDs
- **Session Management**: Handles token refresh and logout
- **Auto-Subscription**: Creates default subscription for new users

### Dashboard (`resources/views/dashboard.blade.php`)
- **User Overview**: Account information and subscription status
- **Quick Actions**: Create memories, view library, profile settings
- **Firebase Status**: Developer information and auth status display

---

## Configuration

### Required Environment Variables
```env
# Application
APP_NAME="MemoWindow"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlite  # or mysql for production

# Firebase (required)
FIREBASE_PROJECT_ID=your-project-id
FIREBASE_API_KEY=your-api-key

# Stripe (for e-commerce)
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...

# File Storage (Firebase Storage recommended)
FILESYSTEM_DISK=local  # or firebase for production
```

### Service Configuration
Edit `config/services.php`:
```php
'firebase' => [
    'project_id' => env('FIREBASE_PROJECT_ID'),
    'api_key' => env('FIREBASE_API_KEY'),
],

'stripe' => [
    'key' => env('STRIPE_KEY'),
    'secret' => env('STRIPE_SECRET'),
],
```

---

## API Endpoints

### Authentication
- `POST /api/auth/firebase/login` - Verify Firebase token and create session
- `POST /api/auth/firebase/refresh` - Refresh access token
- `GET /api/auth/firebase/me` - Get current user info (requires auth)
- `POST /api/auth/firebase/logout` - Sign out user

### Public Routes
- `GET /play/{memory:unique_id}` - Play memory by unique ID (public)
- `GET /api/auth/status` - Check authentication status

### Protected Routes (require auth)
- `GET /dashboard` - Main application interface
- `GET /memories` - User's memory library (to be implemented)
- `GET /memories/create` - Memory creation interface (to be implemented)
- `/profile/*` - Profile management routes

---

## Common Development Tasks

### Creating New Memory Features
1. **Add routes** in `routes/web.php`
2. **Create controller** extending base Controller
3. **Add Blade views** in `resources/views/memories/`
4. **Update Memory model** if needed
5. **Add database migrations** for schema changes

### Adding New API Endpoints
1. **Add routes** to web.php or create api.php
2. **Implement controller methods**
3. **Apply middleware** (firebase.auth for protected routes)
4. **Return JSON responses** with proper error handling

### Frontend Development
- **Styling**: Use TailwindCSS classes, customize in `tailwind.config.js`
- **Interactivity**: Add AlpineJS for reactive components
- **Assets**: Place in `resources/` and reference via Vite helpers
- **Build**: Run `npm run dev` during development, `npm run build` for production

---

## Testing Strategy

### Unit Tests
- Model functionality (Memory, User relationships)
- Service classes (FirebaseAuthService)
- Helper methods and utilities

### Feature Tests
- Authentication flows
- Memory CRUD operations
- API endpoint responses
- File upload processing

### Integration Tests
- Firebase token verification
- Payment processing flows
- Email notifications
- Queue job processing

### Testing Commands
```bash
# Run all tests
php artisan test

# Run specific test files
php artisan test tests/Feature/AuthTest.php

# Run with coverage
php artisan test --coverage
```

---

## Deployment Considerations

### Production Environment
- **Web Server**: Apache/Nginx with proper Laravel configuration
- **PHP**: Version 8.2+ with required extensions
- **Database**: MySQL/PostgreSQL for production (migrate from SQLite)
- **Queue Worker**: Set up supervisor for `queue:listen`
- **File Storage**: Configure Firebase Storage or AWS S3
- **SSL**: Enable HTTPS for secure authentication

### Performance Optimization
- **Caching**: Enable config, route, and view caching
- **CDN**: Serve static assets via CDN
- **Database**: Add proper indexes, optimize queries
- **Images**: Implement lazy loading and image optimization
- **Memory Processing**: Consider queue-based audio processing

### Security
- **Environment**: Secure `.env` file permissions
- **CSRF**: Ensure CSRF tokens on all forms
- **XSS**: Escape all user input in Blade templates
- **SQL Injection**: Use Eloquent ORM and parameter binding
- **Firebase**: Implement proper token validation in production

---

## Troubleshooting

### Common Issues

#### Authentication Problems
```bash
# Clear auth-related caches
php artisan config:clear
php artisan cache:clear

# Check Firebase configuration
php artisan config:show services.firebase
```

#### Database Issues
```bash
# Reset database
php artisan migrate:fresh --seed

# Check database connection
php artisan tinker
>>> DB::connection()->getPdo()
```

#### Asset Build Problems
```bash
# Clear Vite cache
npm run dev -- --force
rm -rf node_modules/.vite

# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install
```

#### Queue Processing
```bash
# Start queue worker
php artisan queue:listen

# Clear failed jobs
php artisan queue:clear
php artisan queue:restart
```

### Development Mode Issues
- **Firebase Auth**: Ensure proper project configuration
- **File Uploads**: Check storage permissions and disk configuration
- **API CORS**: Configure CORS for frontend integration
- **SSL**: Firebase requires HTTPS in production

---

## Future Enhancements

### Planned Features
- **Waveform Generation**: Implement audio-to-waveform processing
- **Memory Management**: Full CRUD interface for user memories
- **Mobile App**: React Native or Flutter app using Firebase APIs
- **Social Features**: Memory sharing, comments, likes
- **Print Customization**: Advanced waveform styling options
- **Analytics Dashboard**: User engagement and business metrics

### Technical Improvements
- **Real-time Features**: WebSocket integration for live updates
- **Caching Strategy**: Redis implementation for better performance
- **Background Processing**: Queue-based audio processing
- **Testing Coverage**: Comprehensive test suite
- **API Documentation**: OpenAPI/Swagger documentation

---

## Resources

### Laravel Documentation
- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Laravel Breeze](https://laravel.com/docs/12.x/starter-kits#breeze)
- [Eloquent Relationships](https://laravel.com/docs/12.x/eloquent-relationships)

### Package Documentation
- [Intervention Image](https://image.intervention.io/v3)
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission/v6/introduction)
- [Stripe PHP](https://stripe.com/docs/api/php)
- [TailwindCSS](https://tailwindcss.com/docs)
- [AlpineJS](https://alpinejs.dev/start-here)

### Firebase Integration
- [Firebase Auth Web](https://firebase.google.com/docs/auth/web/start)
- [Firebase Admin PHP SDK](https://firebase-php.readthedocs.io/)

---

*This WARP documentation is designed to help AI agents and developers quickly understand and work with the MemoWindow-Laravel codebase. For updates or questions, refer to the project repository and Laravel documentation.*
