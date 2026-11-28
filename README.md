# CrunchBox – Customer Loyalty Rewards System

CrunchBox is a web-based customer loyalty and rewards management application designed for a hypothetical biscuit and snacks manufacturing company.

The application helps factories build stronger customer relationships by rewarding customers for purchasing their products. Customers can verify purchases using a unique product QR/scratch code and an uploaded purchase bill. After successful verification and admin approval, customers receive reward points that can be redeemed for available rewards.

## Features

### Customer Module
- Customer registration and login.
- Customer dashboard with available reward points.
- Verify purchases using unique product codes.
- Upload purchase bills for verification.
- View purchase history and verification status.
- Browse available rewards and redeem points.
- Manage personal profile.

### Admin Module
- Admin dashboard with system statistics.
- Add, edit, and delete products.
- View and manage registered customers.
- Approve or reject purchase verification requests.
- Generate and manage unique product codes.
- Create and manage customer rewards.
- View reports and system analytics.

### Security and Verification
- Two-level purchase verification using product codes and purchase bills.
- Unique product codes designed for one-time use.
- Duplicate invoice checking.
- Protection against repeated invalid code attempts.
- Admin approval before awarding reward points.

## Technology Stack

| Technology | Purpose |
|---|---|
| HTML5 | Application structure |
| CSS3 | Styling and layout |
| Bootstrap | Responsive user interface |
| JavaScript | Client-side functionality |
| PHP | Backend development |
| MySQL | Database management |
| XAMPP | Local development environment |

## Project Setup and Installation

### Prerequisites
- XAMPP Server
- PHP
- MySQL
- Web Browser

### Step 1: Clone or Download the Repository

Clone the repository using Git:

```bash
git clone https://github.com/YOUR-USERNAME/CrunchBox.git
```

Alternatively, download the ZIP file and extract it.

### Step 2: Move the Project

Move the extracted `CrunchBox` folder into your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\CrunchBox
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Configure the Database

1. Open phpMyAdmin:

   http://localhost/phpmyadmin

2. Create a MySQL database named:

   `student`

3. Create a MySQL user with the following credentials:

   - Username: `student`
   - Password: `student`

4. Grant the user the required privileges for the `student` database.

5. Import the project's `database.sql` file into the database.

### Step 5: Run the Application

Open your browser and visit:

```text
http://localhost/CrunchBox/
```

### Step 6: Register and Login

1. Open the registration page.
2. Select the Admin role to create the administrator account during initial setup.
3. Register other users as Customers.
4. Log in using your registered credentials.

**Note:** The application is configured for local development using XAMPP and MySQL.

## Database Configuration

The database connection uses the following local development credentials:

```php
Database Name: student
Username: student
Password: student
Host: localhost
```

## Deployed Application

**Live Demo:** Not deployed yet.

The application currently runs locally through XAMPP. 

