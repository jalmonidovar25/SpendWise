# SpendWise

SpendWise is a personal budget and expense tracking web application designed to help users manage their money in an organized and simple way.

## Project Goal

The goal of SpendWise is to make it easier for users to understand where their money is going, manage their expenses, and make better financial decisions.

## Features

- User registration and login
- Add, edit, and delete income and expense records
- Organize transactions into categories
- Set and manage monthly budgets
- Dashboard showing income, expenses, and current balance
- View recent transactions
- View monthly financial reports and charts
- Update account information and password
- Secure user authentication
- Store and manage user data in a database

## Technologies Used

- HTML
- CSS
- PHP
- MySQL / MariaDB
- XAMPP
- Visual Studio Code
- Git and GitHub

## Security Features

- Password hashing
- Session-based authentication
- User-specific data access
- Dedicated database user
- Restricted database permissions
- Separate database configuration file
- Database credentials excluded from GitHub using .gitignore

## Installation Instructions

1. Install XAMPP.
2. Download or clone the SpendWise GitHub repository.
3. Place the SpendWise folder inside the XAMPP htdocs folder.
4. Start Apache and MySQL in XAMPP.
5. Open http://localhost/phpmyadmin/
6. Create a database named spendwise.
7. Import the spendwise.sql file into the database.
8. Create a database user named spendwise_user with localhost as the host and a strong password.
9. Grant SELECT, INSERT, UPDATE, and DELETE permissions on the spendwise database only.
10. Copy config.example.php and rename the copy to config.php.
11. Update config.php with your database credentials.
12. Open http://localhost/SpendWise/ in your browser.
13. Register an account and log in.

## Database Configuration

The config.example.php file is provided as a configuration template.

The actual config.php file is excluded from GitHub to protect database credentials.

Do not upload your actual database password to GitHub.

## Testing

The following features have been manually tested:

- User registration and login
- User logout
- Adding, editing, and deleting transactions
- Dashboard calculations
- Monthly budget management
- Financial reports
- Account settings
- User data privacy
- Database connection and restricted permissions

## Future Improvements

- Savings goals
- AI-based financial insights
- Personalized budgeting recommendations
- Improved mobile responsiveness

## Project Status

Core application development and functional testing are completed. Security improvements and documentation are ongoing.

## Author

Jhoana Almonidovar

Capstone Project - Mobile and Web Development with AI

triOS College