# GetBack Travel Agency
Web Application Development (PHP & MySQL), Jamhuriya University, class CA23s.

## Description
A travel agency website with destinations, packages, booking, payment records, receipts and an admin dashboard.
All page content is read from MySQL. Cookies ("Remember me") and sessions control access; sessions expire after 5 idle minutes.

## Group members
1. (write name and ID)
2. (write name and ID)
3. (write name and ID)

## How to run (XAMPP, PHP 8+)
1. Copy the `getback` folder into `xampp/htdocs`.
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin and import `database/getback.sql`.
4. Open http://localhost/getback
5. Admin login: username `admin`, password `Admin@123` (change it after the first login).

## Folders
- `config/` database connection      - `includes/` shared PHP (session, header, footer, forms)
- `auth/` register, login, logout    - `customer/` bookings and profile
- `admin/` dashboard, users, content - `assets/` CSS, JavaScript, images
- `database/` SQL file               - `uploads/` uploaded pictures
- root `.php` files: public pages (home, destinations, packages, booking, payment, receipt, contact)

## Notes
Payments are a demonstration: no real money moves. An administrator marks a payment as Paid.
"Forgot password" checks username, email and phone because there is no email server.
