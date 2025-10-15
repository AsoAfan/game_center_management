# 🚀 Railway Deployment Guide

## Overview
This guide will help you deploy your Laravel 12 Game Center Management application to Railway.

## Prerequisites
- Railway account at [railway.app](https://railway.app)
- GitHub repository with your code
- Railway CLI (optional): `npm install -g @railway/cli`

## Step 1: Database Setup

### Add PostgreSQL Database
1. In Railway dashboard, click "New" → "Database" → "PostgreSQL"
2. Railway will provide connection details automatically
3. Note the connection variables (they'll be available as environment variables)

## Step 2: Environment Variables

### Option A: Use .env.production file (Recommended)

Create a `.env.production` file in your project root:

```bash
# Create production environment file
cp .env .env.production
```

Then edit `.env.production` and set these values:

```env
APP_NAME="Game Center Management"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app-name.railway.app
APP_KEY=base64:your-generated-key

# Database - PostgreSQL for production
DB_CONNECTION=pgsql
DB_HOST=${{Postgres.PGHOST}}
DB_PORT=${{Postgres.PGPORT}}
DB_DATABASE=${{Postgres.PGDATABASE}}
DB_USERNAME=${{Postgres.PGUSER}}
DB_PASSWORD=${{Postgres.PGPASSWORD}}

# Session and Cache
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Option B: Set Environment Variables in Railway Dashboard

Set these environment variables directly in Railway:

```
APP_NAME=Game Center Management
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-app-name.railway.app
APP_KEY=base64:your-generated-key

DB_CONNECTION=pgsql
DB_HOST=${{Postgres.PGHOST}}
DB_PORT=${{Postgres.PGPORT}}
DB_DATABASE=${{Postgres.PGDATABASE}}
DB_USERNAME=${{Postgres.PGUSER}}
DB_PASSWORD=${{Postgres.PGPASSWORD}}

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Generate APP_KEY
Run this command locally to generate your APP_KEY:
```bash
php artisan key:generate --show
```

### Benefits of Using .env.production

✅ **Version Control**: Keep production settings in your repository  
✅ **Consistency**: Same environment across all deployments  
✅ **Easy Management**: Update settings by editing the file  
✅ **Team Collaboration**: Share production configuration with team  
✅ **Backup**: Environment settings are backed up with your code  

### Important Notes

- **Never commit `.env` files** - only commit `.env.production` as a template
- **Update `.env.production`** when you need to change production settings
- **Railway will override** database variables with their managed PostgreSQL values
- **APP_KEY must be unique** for each environment

## Step 3: Deploy to Railway

### Option A: Deploy from GitHub (Recommended)
1. Connect your GitHub repository to Railway
2. Railway will automatically detect it's a Laravel app
3. Set the environment variables above
4. Deploy!

### Option B: Deploy with Railway CLI
```bash
# Install Railway CLI
npm install -g @railway/cli

# Login to Railway
railway login

# Initialize project
railway init

# Deploy
railway up
```

## Step 4: Post-Deployment Setup

### Run Migrations
After deployment, run migrations:
```bash
# Using Railway CLI
railway run php artisan migrate

# Or in Railway dashboard, go to your service → Deployments → View Logs → Run Command
php artisan migrate
```

### Seed Database (Optional)
```bash
railway run php artisan db:seed
```

## Step 5: Configure Domain (Optional)

1. In Railway dashboard, go to your service
2. Click "Settings" → "Domains"
3. Add a custom domain or use the provided Railway domain

## File Structure for Railway

The following files are already created for Railway deployment:

- `railway.json` - Railway configuration
- `nixpacks.toml` - Build configuration

## Environment Variables Reference

### Database (PostgreSQL)
- `DB_CONNECTION=pgsql`
- `DB_HOST` - Provided by Railway PostgreSQL service
- `DB_PORT` - Provided by Railway PostgreSQL service  
- `DB_DATABASE` - Provided by Railway PostgreSQL service
- `DB_USERNAME` - Provided by Railway PostgreSQL service
- `DB_PASSWORD` - Provided by Railway PostgreSQL service

### Application
- `APP_NAME` - Your app name
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` - Your Railway app URL
- `APP_KEY` - Generated Laravel key

### Session & Cache
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=database`

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify PostgreSQL service is running
   - Check environment variables are set correctly
   - Ensure migrations have been run

2. **Asset Loading Issues**
   - Run `npm run build` locally and commit changes
   - Check that Vite is building assets correctly

3. **Permission Errors**
   - Ensure storage directory is writable
   - Check file permissions

### View Logs
```bash
# Using Railway CLI
railway logs

# Or in Railway dashboard
# Go to your service → Deployments → View Logs
```

### Run Commands
```bash
# Using Railway CLI
railway run php artisan migrate
railway run php artisan config:clear
railway run php artisan cache:clear

# Or in Railway dashboard
# Go to your service → Deployments → Run Command
```

## Performance Optimization

### Enable Caching
```bash
railway run php artisan config:cache
railway run php artisan route:cache
railway run php artisan view:cache
```

### Optimize Composer
The `composer.json` already includes optimization:
- `--no-dev` - Excludes development dependencies
- `--optimize-autoloader` - Optimizes autoloader

## Security Considerations

1. **Environment Variables**: Never commit `.env` files
2. **APP_DEBUG**: Always set to `false` in production
3. **APP_KEY**: Generate a unique key for production
4. **Database**: Use Railway's managed PostgreSQL service

## Monitoring

Railway provides:
- Real-time logs
- Performance metrics
- Error tracking
- Resource usage monitoring

## Scaling

Railway automatically handles:
- Load balancing
- Auto-scaling based on traffic
- Health checks
- Zero-downtime deployments

## Support

- Railway Documentation: [docs.railway.app](https://docs.railway.app)
- Railway Discord: [discord.gg/railway](https://discord.gg/railway)
- Laravel Documentation: [laravel.com/docs](https://laravel.com/docs)

---

Your Game Center Management application should now be successfully deployed on Railway! 🎉
