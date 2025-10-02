# 🚀 Local Production Environment Setup

This guide helps you run your Laravel application in production mode locally for testing purposes.

## 📋 Overview

You now have **two separate environments** running simultaneously:

- **Development**: `http://localhost:8000` (with debugging, hot reload, etc.)
- **Production**: `http://localhost:8001` (optimized, minified, production-like)

## 🛠️ Quick Start

### Start Production Server
```bash
./run-production.sh
```
- Runs on: `http://localhost:8001`
- Environment: `production`
- Debug: `false`
- Optimized assets
- Cached configurations

### Start Development Server
```bash
./run-development.sh
```
- Runs on: `http://localhost:8000`
- Environment: `local`
- Debug: `true`
- Hot reload enabled
- Development assets

## 🔧 Manual Commands

### Production Mode
```bash
# Set production environment
export APP_ENV=production

# Clear and optimize caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Build production assets
npm run build

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start production server
php artisan serve --host=0.0.0.0 --port=8001 --env=production
```

### Development Mode
```bash
# Set development environment
export APP_ENV=local

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Start development server
php artisan serve --host=0.0.0.0 --port=8000
```

## 📁 Environment Files

- **`.env`** - Development environment (default)
- **`.env.production`** - Production environment settings

## 🔍 Key Differences

| Feature | Development | Production |
|---------|-------------|------------|
| **Debug Mode** | `true` | `false` |
| **Error Display** | Detailed | Generic |
| **Asset Loading** | Hot reload | Compiled |
| **Caching** | Disabled | Enabled |
| **Log Level** | `debug` | `error` |
| **Performance** | Slower | Optimized |

## 🧪 Testing Production Features

### 1. Performance Testing
- Test how your app performs with optimized assets
- Check loading times and responsiveness
- Verify caching works correctly

### 2. Error Handling
- Test error pages (404, 500, etc.)
- Verify error logging works
- Check that sensitive info isn't exposed

### 3. Asset Optimization
- Verify CSS/JS are minified
- Check image optimization
- Test asset loading performance

### 4. Security Testing
- Test with debug mode disabled
- Verify error messages don't expose sensitive data
- Check production security headers

## 🚨 Important Notes

### Database
- Both environments use the **same database**
- Production changes affect development data
- Consider using separate databases for true isolation

### File Storage
- Both environments share the same storage
- Uploaded files are shared between environments
- Consider separate storage for true isolation

### Sessions
- Sessions are shared between environments
- Logging into one environment affects the other
- Consider separate session storage for true isolation

## 🔄 Switching Between Environments

### Quick Switch
```bash
# Stop current server (Ctrl+C)
# Then run the desired environment:

# For development
./run-development.sh

# For production
./run-production.sh
```

### Manual Switch
```bash
# Copy desired environment file
cp .env.production .env  # Switch to production
cp .env .env.production  # Switch to development (if you modified .env)

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Restart server
php artisan serve --host=0.0.0.0 --port=8000
```

## 🐛 Troubleshooting

### Production Server Won't Start
```bash
# Check if port 8001 is available
lsof -i :8001

# Kill process using port 8001
sudo kill -9 $(lsof -t -i:8001)

# Try again
./run-production.sh
```

### Assets Not Loading
```bash
# Rebuild assets
npm run build

# Clear caches
php artisan view:clear
php artisan cache:clear
```

### Configuration Issues
```bash
# Clear all caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Rebuild configuration cache
php artisan config:cache
```

## 📊 Monitoring

### Check Environment
```bash
# Check current environment
php artisan env

# Check configuration
php artisan config:show app.env
```

### View Logs
```bash
# Development logs
tail -f storage/logs/laravel.log

# Production logs (same file, different log level)
tail -f storage/logs/laravel.log
```

## 🎯 Best Practices

1. **Always test in production mode** before deploying
2. **Use separate databases** for true environment isolation
3. **Monitor performance** differences between environments
4. **Test error handling** in production mode
5. **Verify asset optimization** works correctly
6. **Check security settings** in production mode

## 🚀 Deployment Preparation

This local production setup helps you:
- Test production optimizations
- Verify asset building works
- Check error handling
- Test performance improvements
- Validate production configurations

Use this setup to ensure your app works perfectly before deploying to a real production server!
