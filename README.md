# 🩸 Blood Donation Coordination System

A PHP web application (custom MVC, no framework) that connects blood **Donors**
with **Requesters** (people needing blood) and gives an **Admin** oversight of
the whole platform.

## Tech Stack
- PHP (procedural + OOP, custom lightweight MVC)
- MySQL (via PDO)
- HTML5 / CSS3
- PHP Sessions (login state) + Cookies ("Remember Me" auto-login)

## Folder Structure (MVC)
```
blood-donation-system/
├── config/
│   ├── config.php          # session_start(), base URL, timezone
│   └── database.php        # PDO connection
├── core/
│   ├── Controller.php       # base Controller (view rendering, auth guards)
│   └── Model.php             # base Model (shared PDO instance)
├── models/                   # M — data layer
│   ├── User.php
│   ├── BloodRequest.php
│   └── Donation.php
├── controllers/               # C — application logic
│   ├── AuthController.php     # login / register / logout / profile
│   ├── DonorController.php
│   ├── RequesterController.php
│   └── AdminController.php
├── views/                      # V — presentation layer
│   ├── layout/ (header.php, footer.php)
│   ├── auth/
│   ├── donor/
│   ├── requester/
│   └── admin/
├── public/                      # web root (only this folder should be exposed)
│   ├── index.php                # front controller / router
│   ├── css/style.css
│   └── hash_generator.php       # dev utility, delete before deployment
└── database.sql                  # schema + seed admin account
```

## How Routing Works
Everything goes through `public/index.php`, which reads `?url=controller/action/param`
and dispatches to the matching Controller/Method — classic front-controller MVC.

Examples:
- `index.php?url=auth/login` → `AuthController::login()`
- `index.php?url=donor/dashboard` → `DonorController::dashboard()`
- `index.php?url=requester/viewRequest/5` → `RequesterController::viewRequest(5)`

## Authentication (Session + Cookie)
- On login, credentials are checked with `password_verify()`.
- A **PHP session** (`$_SESSION['user_id']`, `user_name`, `user_role`) tracks
  the logged-in user across pages.
- If "Remember me" is checked, a random token is generated, hashed with
  SHA-256, stored in the `users.remember_token` column, and the **raw token
  is stored in an HttpOnly cookie** (`remember_token`, 30-day expiry).
  On future visits (even after the session expires), `index.php` checks this
  cookie and silently logs the user back in.
- Logging out destroys the session AND clears the remember-me cookie
  (both client-side and in the database).
- `Controller::requireLogin()` and `Controller::requireRole([...])` act as
  route guards for protected pages.

## User Roles & Distinct Features

| Role | Distinct Features |
|------|--------------------|
| **Donor** | Toggle availability on/off · Browse & filter open blood requests by blood group · Pledge to donate for a request · View personal donation history |
| **Requester** | Post a new blood request (patient, hospital, urgency, units) · Search the donor directory by blood group · Track request status & see which donors pledged, mark fulfilled/cancelled |
| **Admin** | View system-wide statistics dashboard · Manage all users (block/unblock donors & requesters) · Moderate/cancel any blood request in the system |

Common to all: Register, Login/Logout, Edit Profile, Change Password.

## Setup Instructions (XAMPP / WAMP / LAMP)
1. Copy the whole `blood-donation-system` folder into your server's
   document root (e.g. `htdocs/`).
2. Create the database by importing `database.sql`
   (`mysql -u root -p < database.sql` or via phpMyAdmin).
3. Edit `config/database.php` with your MySQL username/password if different
   from the defaults (`root` / empty password).
4. Update `BASE_URL` in `config/config.php` to match your folder path, e.g.
   `define('BASE_URL', '/blood-donation-system/public');`
5. Visit `http://localhost/blood-donation-system/public/index.php?url=auth/login`
6. Login with the seeded admin account:
   - Email: `admin@blooddonation.com`
   - Password: `Admin@123`
7. Register a Donor and a Requester account to test the full flow.
8. Delete `public/hash_generator.php` before deploying live.
