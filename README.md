# Mero Swasthya Sathi

A luxurious, full-stack Hospital Management System built with PHP, MySQL, and Bootstrap 5. This system provides comprehensive appointment management for both patients and administrators.

## 🔐 Admin Login Credentials

**IMPORTANT:** Use these credentials to access the admin panel after setup.

- **Username**: `admin`
- **Password**: `admin@1234`
- **Login URL**: `http://localhost/hospital/admin/login.php`

---

## 🚀 Quick Setup Guide

### Prerequisites
- XAMPP installed and running
- PHP 7.4 or higher
- MySQL
- Web browser

### Installation Steps

1. **Start XAMPP Services**
   - Open XAMPP Control Panel
   - Start **Apache** and **MySQL** services

2. **Copy Project Files**
   - Copy the entire project folder to `C:\xampp\htdocs\hospital`
   - Ensure all files are in the correct directory structure

3. **Setup Database**
   - Open phpMyAdmin: `http://localhost/phpmyadmin`
   - Click on **"Import"** tab
   - Choose file: `database/schema.sql`
   - Click **"Go"** to import
   - Database `hospital_management` will be created automatically

4. **Configure Database (if needed)**
   - Open `config/database.php`
   - Default XAMPP settings should work:
     ```php
     DB_HOST: localhost
     DB_USER: root
     DB_PASS: (empty)
     DB_NAME: hospital_management
     ```
   - Update only if you have custom MySQL credentials

5. **Access the Application**
   - Homepage: `http://localhost/hospital/`
   - Admin Login: `http://localhost/hospital/admin/login.php`
   - Patient Registration: `http://localhost/hospital/patient/register.php`

### Verify Installation

1. Open browser and go to: `http://localhost/hospital/`
2. You should see the homepage with hero carousel
3. Click on **"Admin"** in navigation
4. Login with:
   - Username: `admin`
   - Password: `admin@1234`
5. You should see the admin dashboard

---

## 🎯 Features

### Patient Features
- **User Registration & Login**: Secure patient authentication
- **Doctor Availability Check**: Search for available doctors by specialization and date
- **Appointment Booking**: Book appointments with available time slots
- **Appointment History**: View all past and upcoming appointments with filtering

### Admin Features
- **Admin Dashboard**: Overview with key statistics
- **Appointment Management**: View, filter, and update appointment statuses (Pending, Approved, Cancelled)
- **Doctor Availability Check**: Check doctor schedules for specific dates
- **Doctor Management**: Full CRUD operations (Create, Read, Update, Delete) for doctors

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Custom CSS
- **Server**: XAMPP (Apache, MySQL, PHP)
- **Icons**: Bootstrap Icons

## 📋 Prerequisites

- XAMPP installed and running
- PHP 7.4 or higher
- MySQL
- Web browser (Chrome, Firefox, Edge, etc.)

## 📋 Detailed Setup Instructions

### Step 1: Install XAMPP

1. Download XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Install XAMPP (choose default installation path: `C:\xampp`)
3. Open XAMPP Control Panel
4. Start **Apache** and **MySQL** services (click "Start" button)

### Step 2: Place Project Files

1. Copy the entire `hospital` folder to: `C:\xampp\htdocs\`
2. Final path should be: `C:\xampp\htdocs\hospital\`
3. Ensure all subdirectories are copied:
   - `admin/`
   - `patient/`
   - `config/`
   - `database/`
   - `assets/`

### Step 3: Create Database

**Method 1: Using phpMyAdmin Import (Recommended)**
1. Open browser and go to: `http://localhost/phpmyadmin`
2. Click on **"Import"** tab (top menu)
3. Click **"Choose File"** button
4. Navigate to: `C:\xampp\htdocs\hospital\database\schema.sql`
5. Click **"Go"** button at the bottom
6. Wait for success message: "Import has been successfully finished"

**Method 2: Manual SQL Execution**
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click on **"SQL"** tab
3. Copy entire content from `database/schema.sql`
4. Paste in SQL textarea
5. Click **"Go"** button

### Step 4: Verify Database Configuration

1. Open file: `C:\xampp\htdocs\hospital\config\database.php`
2. Default settings (should work for standard XAMPP):
   ```php
   DB_HOST: 'localhost'
   DB_USER: 'root'
   DB_PASS: '' (empty string)
   DB_NAME: 'hospital_management'
   ```
3. Only change if you have custom MySQL username/password

### Step 5: Test the Installation

1. **Test Homepage**
   - Open: `http://localhost/hospital/`
   - Should display homepage with carousel

2. **Test Admin Login**
   - Go to: `http://localhost/hospital/admin/login.php`
   - Login with:
     - Username: `admin`
     - Password: `admin@1234`
   - Should redirect to admin dashboard

3. **Test Patient Registration**
   - Go to: `http://localhost/hospital/patient/register.php`
   - Fill form and register a test patient

## 🔐 Login Credentials

### Admin Panel
- **URL**: `http://localhost/hospital/admin/login.php`
- **Username**: `admin`
- **Password**: `admin@1234`

### Patient Portal
- **Registration URL**: `http://localhost/hospital/patient/register.php`
- **Login URL**: `http://localhost/hospital/patient/login.php`
- Patients must register first (no default patient account)

## 📁 Project Structure

```
hospital/
├── admin/
│   ├── login.php              # Admin login page
│   ├── logout.php             # Admin logout
│   ├── dashboard.php          # Admin dashboard
│   ├── appointments.php       # Appointment management
│   ├── doctors.php            # Doctor management
│   ├── add_doctor.php         # Add doctor handler
│   └── update_doctor.php      # Update doctor handler
├── patient/
│   ├── login.php              # Patient login
│   ├── register.php           # Patient registration
│   ├── logout.php             # Patient logout
│   ├── dashboard.php          # Patient dashboard
│   ├── book_appointment.php   # Book appointment page
│   └── appointments.php       # Patient appointment history
├── config/
│   └── database.php           # Database configuration
├── database/
│   └── schema.sql             # Database schema
├── assets/
│   └── css/
│       └── style.css          # Custom styles
├── index.php                  # Homepage
└── README.md                  # This file
```

## 🎨 UI Features

- **Luxurious Design**: Modern, clean interface with premium aesthetics
- **Responsive Layout**: Works seamlessly on desktop, tablet, and mobile devices
- **Hero Carousel**: Beautiful image slider on homepage
- **Smooth Animations**: Hover effects and transitions throughout
- **Professional Color Scheme**: Deep blues, silvers, and clean whites

## 🔒 Security Features

- Password hashing using PHP's `password_hash()` function
- Prepared statements to prevent SQL injection
- Session-based authentication
- Input validation and sanitization

## 📝 Usage Guide

### For Patients

1. **Register**: Go to Patient Registration and create an account
2. **Login**: Use your email and password to login
3. **Check Availability**: 
   - Select your disease/ailment (specialization)
   - Choose a desired date
   - View available doctors and time slots
4. **Book Appointment**: Click on an available time slot and confirm
5. **View Appointments**: Check your appointment history and status

### For Administrators

1. **Login**: Use admin credentials to access admin panel
2. **Dashboard**: View system statistics
3. **Manage Appointments**:
   - View all appointments with filters
   - Check doctor availability for specific dates
   - Approve or cancel pending appointments
4. **Manage Doctors**:
   - Add new doctors with their availability schedule
   - Edit existing doctor information
   - Delete doctors (if no appointments exist)
   - View doctor availability schedules

## 🗄️ Database Schema

### Tables

- **doctors**: Stores doctor information and availability (JSON format)
- **patients**: Stores patient registration data
- **appointments**: Stores appointment bookings with status
- **admin**: Stores admin login credentials

### Availability Format

Doctor availability is stored in JSON format:
```json
{
  "Monday": ["09:00-12:00", "14:00-17:00"],
  "Tuesday": ["09:00-12:00"],
  "Wednesday": ["09:00-12:00", "14:00-17:00"],
  "Thursday": ["09:00-12:00"],
  "Friday": ["09:00-12:00"]
}
```

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config/database.php`
- Verify database `hospital_management` exists

### Page Not Found (404)
- Check that files are in the correct directory (`htdocs/hospital/`)
- Verify Apache is running in XAMPP
- Check URL path: `http://localhost/hospital/`

### Session Issues
- Ensure PHP sessions are enabled
- Check file permissions
- Clear browser cache and cookies

### Styling Not Loading
- Check browser console for errors
- Verify Bootstrap CDN is accessible
- Ensure `assets/css/style.css` path is correct

## 📄 License

This project is Created By Aayush Sapkota & Prabath Rai and it is an open source and available for educational purposes.

## 👨‍💻 Development

### Adding New Features

1. Follow the existing code structure
2. Use prepared statements for database queries
3. Maintain the luxurious UI design
4. Test thoroughly before deployment

### Customization

- **Colors**: Edit CSS variables in `assets/css/style.css`
- **Database**: Modify `database/schema.sql` and re-import
- **Features**: Extend functionality in respective PHP files

## 📞 Support

For issues or questions, please check:
- PHP error logs in XAMPP
- MySQL error logs
- Browser console for JavaScript errors

## 🎉 Credits

Built with:
- Bootstrap 5
- Bootstrap Icons
- Google Fonts (Montserrat, Poppins)
- PHP & MySQL

---

**Enjoy using the Hospital Management System!** 🏥✨



