#!/bin/bash

echo "🚀 Booking App - Complete Installation Script"
echo "=============================================="

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Docker is not running. Please start Docker and try again."
    exit 1
fi

# Check if Docker Compose is available
if ! docker compose version > /dev/null 2>&1; then
    echo "❌ Docker Compose V2 is not available. Please install Docker Compose V2 or use 'docker-compose' if you have the standalone version."
    echo "   Modern Docker installations include Docker Compose V2. If you're using an older version, you may need to update Docker."
    exit 1
fi

# Setup environment files
echo "🔧 Setting up environment files..."
cat > backend/.env << EOF
APP_NAME="Booking App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8080

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=booking_app
DB_USERNAME=booking_user
DB_PASSWORD=password

BROADCAST_DRIVER=log
CACHE_DRIVER=redis
FILESYSTEM_DISK=local
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
SESSION_LIFETIME=120

REDIS_HOST=redis
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="\${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_APP_NAME="\${APP_NAME}"
VITE_PUSHER_APP_KEY="\${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="\${PUSHER_HOST}"
VITE_PUSHER_PORT="\${PUSHER_PORT}"
VITE_PUSHER_SCHEME="\${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="\${PUSHER_APP_CLUSTER}"
EOF

# Build and start containers
echo "📦 Building and starting containers..."
docker compose up -d --build

# Wait for containers to be ready
echo "⏳ Waiting for containers to be ready..."
sleep 20

# Check if containers are running
echo "🔍 Checking container status..."
if ! docker compose ps app | grep -q "Up"; then
    echo "❌ Backend container failed to start"
    docker compose logs app
    exit 1
fi

if ! docker compose ps frontend | grep -q "Up"; then
    echo "❌ Frontend container failed to start"
    docker compose logs frontend
    exit 1
fi

if ! docker compose ps db | grep -q "Up"; then
    echo "❌ Database container failed to start"
    docker compose logs db
    exit 1
fi

# Wait for database to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Install Laravel dependencies
echo "📦 Installing Laravel dependencies..."
docker compose exec -T app composer install --no-interaction --optimize-autoloader

# Create bootstrap cache directory for Laravel 11
echo "🔧 Setting up Laravel 11 directories..."
docker compose exec -T app mkdir -p bootstrap/cache storage/logs storage/framework/cache storage/framework/sessions storage/framework/views
docker compose exec -T app chmod -R 755 bootstrap/cache storage

# Generate application key
echo "🔑 Generating application key..."
docker compose exec -T app php artisan key:generate --force

# Clear and cache config
echo "⚙️ Caching configuration..."
docker compose exec -T app php artisan config:clear
docker compose exec -T app php artisan config:cache

# Run database migrations
echo "🗄️ Running database migrations..."
docker compose exec -T app php artisan migrate --force

# Seed the database
echo "🌱 Seeding database with sample data..."
docker compose exec -T app php artisan db:seed --force

# Clear caches
echo "🧹 Clearing caches..."
docker compose exec -T app php artisan cache:clear
docker compose exec -T app php artisan route:clear
docker compose exec -T app php artisan view:clear

# Install frontend dependencies
echo "📦 Installing frontend dependencies..."
docker compose exec -T frontend npm install

echo ""
echo "✅ Installation completed successfully!"
echo ""
echo "🌐 Application URLs:"
echo "   Frontend: http://localhost:3000"
echo "   Backend API: http://localhost:8080"
echo "   API Documentation: http://localhost:8080/api/v1"
echo ""
echo "📋 Useful commands:"
echo "   View logs: docker compose logs -f"
echo "   Stop app: docker compose down"
echo "   Restart app: docker compose restart"
echo ""
echo "🎉 Your Laravel 11 booking app is ready to use!"
