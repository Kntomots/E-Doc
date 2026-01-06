# E-DOC - Electronic Medical Clinic Platform

## About
E-DOC is an electronic platform designed to connect doctors and patients for easier management of medical needs. The platform provides a secure environment for doctors and patients to manage appointments, medical records, and account settings.

## Features
- User registration and authentication for patients and doctors
- Appointment booking and management
- Patient and doctor profile management
- Office registration for healthcare providers
- Personal appointment history
- Contact management

## How to Run

### Prerequisites
- WAMP Stack (or similar) with PHP support
- MySQL database
- Modern web browser

### Installation
1. Clone or download this project into your WAMP `www` folder:
   ```
   c:\wamp64\www\
   ```

2. Create the required database and import any necessary database schemas

3. Start your WAMP server (Apache + MySQL)

4. Open your browser and navigate to:
   ```
   http://localhost/e-doc/
   ```

### First Time Users
- Click **ΕΓΓΡΑΦΗ** (Register) to create a new account
- Choose to register as a patient or healthcare provider
- Log in with your credentials
- Start booking or managing appointments

## File Structure
- `index.php` - Home/Landing page
- `login.php` - User login page
- `register.php` - User registration page
- `docAppointments.php` - Doctor appointments management
- `personalAppointments.php` - Patient appointments management
- `patients.php` - Patient list management
- `contact.php` - Contact page
- `css/` - Stylesheets
- `js/` - JavaScript files for validation and form handling
- `images/` - Logo and other images

## Technologies Used
- PHP
- MySQL
- Bootstrap 5 (CSS Framework)
- JavaScript

---

## Index Page Screenshot

![E-DOC Index Page](images/index-page-screenshot.png)

*Welcome screen of the E-DOC platform (see `index.php`)*
