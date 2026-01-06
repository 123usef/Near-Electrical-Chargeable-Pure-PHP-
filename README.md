# SmartIOT - EV Charging Station Management System

A comprehensive web-based platform for managing electric vehicle (EV) charging stations. This system provides user booking capabilities, real-time charging monitoring, payment processing, and administrative controls.

## Features

### User Features
- **User Authentication** - Secure registration and login with password hashing
- **Station Browser** - View all available charging stations with real-time status
- **Smart Booking System** - Book 45-minute charging slots with conflict detection
- **Real-time Charging Monitor** - Track charging progress with live updates
- **Payment Processing** - Integrated payment system for charging sessions
- **Alert Notifications** - Receive system-wide alerts and announcements
- **Station Locator** - Interactive map showing station locations

### Admin Features
- **Station Management** - Add, edit, and delete charging stations
- **Booking Monitor** - View all bookings filtered by date and station
- **User Management** - View registered users
- **Alert Broadcasting** - Send alerts to all system users

## Tech Stack

- **Backend:** PHP 8.x
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **CSS Framework:** Bootstrap 5.3
- **Maps:** Leaflet.js with OpenStreetMap
- **Icons:** Font Awesome 6

## Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 5.7+ or MariaDB 10.4+
- Apache/Nginx web server
- XAMPP/WAMP/LAMP stack (recommended for local development)

### Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/SmartIOT.git
   cd SmartIOT
   ```

2. **Import the database**
   ```bash
   mysql -u root -p < ev.sql
   ```
   Or import `ev.sql` via phpMyAdmin

3. **Configure the database connection**

   Copy the example configuration file:
   ```bash
   cp config/config.example.php config/config.local.php
   ```

   Edit `config/config.local.php` with your database credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('DB_NAME', 'ev');
   ```

4. **Set up your web server**

   Point your web server document root to the project directory, or place the project in your web server's htdocs/www folder.

5. **Access the application**

   Open your browser and navigate to:
   ```
   http://localhost/SmartIOT
   ```

## Database Schema

The system uses the following database tables:

| Table | Description |
|-------|-------------|
| `users` | User accounts and authentication |
| `stations` | Charging station information |
| `charging_stations` | Station coordinates for map display |
| `charging_sessions` | Active and historical charging records |
| `charging_time_slots` | Time slot booking system |
| `payments` | Payment transaction records |
| `paymentdetails` | Payment card information |
| `alerts` | System alerts and notifications |
| `user_alerts` | User-alert mapping table |
| `system_alerts` | System-wide alert storage |

## Project Structure

```
SmartIOT/
├── config/
│   ├── config.php           # Main configuration
│   └── config.example.php   # Example configuration template
├── img/                     # Image assets
├── index.html               # Login/Registration page
├── login.php                # Authentication handler
├── register.php             # User registration
├── logout.php               # Session termination
├── dashboard.php            # User dashboard
├── admindashboard.php       # Admin control panel
├── booking.php              # Booking API endpoint
├── payment.php              # Payment processing
├── charging_details.php     # Charging progress display
├── alerts.php               # Alerts display page
├── locator.html             # Station map locator
├── get_available_slots.php  # Time slots API
├── fetch_bookings.php       # Bookings API (admin)
├── send_alert.php           # Alert broadcast handler
├── db_connection.php        # Database connection
├── dashboard.css            # Main stylesheet
└── ev.sql                   # Database schema
```

## Configuration Options

The following settings can be configured in `config/config.local.php`:

| Setting | Default | Description |
|---------|---------|-------------|
| `DB_HOST` | localhost | Database host |
| `DB_USERNAME` | root | Database username |
| `DB_PASSWORD` | (empty) | Database password |
| `DB_NAME` | ev | Database name |
| `APP_DEBUG` | false | Enable debug mode |
| `APP_TIMEZONE` | UTC | Application timezone |
| `CHARGING_START_HOUR` | 6 | Station opening hour |
| `CHARGING_END_HOUR` | 22 | Station closing hour |
| `SLOT_DURATION_MINUTES` | 45 | Booking slot duration |
| `CHARGING_RATE_PER_MINUTE` | 0.50 | Charging rate per minute |

## API Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `booking.php` | POST | Create new booking |
| `get_available_slots.php` | GET | Get available time slots |
| `fetch_bookings.php` | GET | Get bookings (admin) |
| `get_stations.php` | GET | Get station list |
| `fetch_alerts.php` | GET | Get system alerts |

## Usage

### For Users

1. Register a new account or login with existing credentials
2. Browse available charging stations on the dashboard
3. Select a station and choose your preferred time slot
4. Confirm your booking and monitor charging progress
5. Complete payment after charging session

### For Administrators

1. Login with admin credentials
2. Access the admin dashboard to manage stations
3. Monitor all bookings in real-time
4. Send system-wide alerts to users
5. View registered user information

## Creating an Admin User

To create an admin user, insert a new user with the 'admin' role:

```sql
INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@example.com', '$2y$10$YourHashedPassword', 'admin');
```

Generate the password hash using PHP:
```php
echo password_hash('your_password', PASSWORD_DEFAULT);
```

## Screenshots

### User Dashboard
The main dashboard displays all available charging stations with their current status.

### Booking System
Users can select time slots with visual feedback on availability.

### Admin Panel
Administrators have full control over stations, bookings, and system alerts.

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/new-feature`)
3. Commit your changes (`git commit -m 'Add new feature'`)
4. Push to the branch (`git push origin feature/new-feature`)
5. Open a Pull Request

## License

This project is open source and available under the [MIT License](LICENSE).

## Author

**Programming in the Kitchen**

---

*Built with passion for sustainable transportation.*
