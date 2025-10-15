#!/bin/bash

# Railway Deployment Script for Game Center Management
# This script helps prepare and deploy your Laravel app to Railway

echo "🚀 Railway Deployment Script for Game Center Management"
echo "======================================================"

# Check if Railway CLI is installed
if ! command -v railway &> /dev/null; then
    echo "❌ Railway CLI not found. Installing..."
    npm install -g @railway/cli
fi

# Check if logged in to Railway
if ! railway whoami &> /dev/null; then
    echo "🔐 Please log in to Railway:"
    railway login
fi

echo "📦 Building assets for production..."
npm run build

echo "🔧 Setting up production environment..."
# Copy production environment file if it exists
if [ -f ".env.production" ]; then
    echo "Using .env.production file"
    cp .env.production .env
else
    echo "⚠️  .env.production not found. Please create it with production settings."
    echo "You can copy your current .env file: cp .env .env.production"
    echo "Then edit .env.production with production values."
fi

echo "🔧 Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "📝 Committing changes..."
git add .
git commit -m "Prepare for Railway deployment"

echo "🚀 Deploying to Railway..."
railway up

echo "✅ Deployment complete!"
echo ""
echo "Next steps:"
echo "1. Set environment variables in Railway dashboard"
echo "2. Run migrations: railway run php artisan migrate"
echo "3. Seed database (optional): railway run php artisan db:seed"
echo ""
echo "Check your deployment at: https://your-app-name.railway.app"
