# Booking App - Appointment Scheduling System

A complete appointment scheduling system built with Laravel backend API and Vue.js frontend, containerized with Docker.

## 🚀 Quick Start

### Prerequisites
- Docker and Docker Compose installed (Docker Compose V2)
- Git

### Installation & Startup

1. **Clone the repository**
   ```bash
   git clone https://github.com/darmis/test-booking-app.git
   cd test-booking-app
   ```

2. **Start the application**
   ```bash
   ./install.sh
   ```
   
   This single command will:
   - Set up environment files
   - Build and start Docker containers
   - Install Laravel dependencies (`composer install`)
   - Generate application key
   - Run database migrations
   - Seed the database with sample data
   - Install frontend dependencies
   - Clear and cache configurations

3. **Access the application**
   - **Frontend**: http://localhost:3000
   - **Backend API**: http://localhost:8080
   - **Test Booking Interface**: http://localhost:3000/test

## 🎯 Features

### For Clients:
- **Date Selection**: Interactive calendar with week view
- **Time Slot Booking**: Real-time availability checking
- **Service Selection**: Choose from available services with pricing
- **Email Confirmation**: Secure booking confirmation via email
- **Responsive Design**: Works on desktop and mobile devices

### For Admins:
- **Service Management**: Create, edit, and manage services
- **Working Hours**: Configure business hours for each day of the week
- **Real-time Updates**: Changes reflect immediately in booking system

## 📱 Usage

### Booking an Appointment

1. **Visit the frontend** at http://localhost:3000
2. **Select a service** from the available options
3. **Choose a date** using the calendar interface
4. **Pick an available time slot**
5. **Enter your email** and optional details
6. **Confirm your booking**
7. **Check your email** for confirmation link
8. **Click the confirmation link** to complete your booking

### Admin Management

1. **Navigate to Admin** panel at http://localhost:3000/admin
2. **Manage Services**:
   - Add new services with pricing and duration
   - Edit existing services
   - Deactivate services
3. **Configure Working Hours**:
   - Set business hours for each day
   - Create multiple time ranges per day
   - Enable/disable specific hours

## 🧪 Testing

### Test Booking Interface
Visit http://localhost:3000/test to access the comprehensive testing interface that allows you to:
- Create test bookings
- Simulate email confirmations
- Test the complete booking flow
- Debug API connections
- Monitor booking statuses

### Manual Testing Scenarios

**Basic Booking Flow**
   - Select service → Choose date → Pick time → Enter email → Confirm

### Manual Startup (Alternative to install.sh)

If you prefer to start services manually:

1. **Start Docker containers**
   ```bash
   docker compose up -d --build
   ```

2. **Backend setup**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate
   docker compose exec app php artisan db:seed
   ```

3. **Frontend setup**
   ```bash
   docker compose exec frontend npm install
   ```

4. **Access the application**
   - Frontend: http://localhost:3000
   - Backend: http://localhost:8080