# Prison Management System v2.0
## Integrated Full-Stack PHP + MySQL Application

---

## Project Structure

```
pms-integrated/
├── config/
│   ├── config.php          <- DB credentials + PDO connection
│   └── constants.php       <- All app-wide constants & paths
├── src/
│   ├── includes/
│   │   ├── auth/
│   │   │   ├── Auth.php           <- Unified Auth (Admin/Officer/Warden)
│   │   │   ├── login_handler.php  <- POST login handler
│   │   │   └── logout.php         <- Session destroy + redirect
│   │   ├── database/
│   │   │   ├── prisoner.php  <- Add, status, dateout, transfer, IPC
│   │   │   ├── staff.php     <- Add/delete Officer & Warden
│   │   │   └── visitor.php   <- Register visitor + visit
│   │   └── init.php          <- Bootstrap: PDO, Auth, helpers
│   └── views/
│       ├── layouts/
│       │   └── layout.php    <- Sidebar + topbar master layout
│       └── pages/            <- All 19 page views
├── public/
│   ├── index.php     <- Single entry point (all routing)
│   └── .htaccess     <- URL rewriting + security headers
├── logs/             <- Error logs (writable)
├── .htaccess         <- Block direct access to src/config
├── prisondb.sql      <- Complete DB schema + seed data
└── README.md
```

---

## Installation

### Requirements
- PHP 8.0+, MySQL 5.7+ / MariaDB 10.3+, Apache with mod_rewrite

### Step 1 - Import Database
```bash
mysql -u root -p < prisondb.sql
```

### Step 2 - Configure Credentials
Edit `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'prisondb');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_URL', 'http://localhost/pms/public/');
```

### Step 3 - Deploy Files
Copy entire folder to your web root:
- XAMPP: `C:/xampp/htdocs/pms/`
- WAMP:  `C:/wamp64/www/pms/`
- LAMP:  `/var/www/html/pms/`

### Step 4 - Open Browser
```
http://localhost/pms/public/
```

---

## Login Credentials

| Role    | Username              | Password         |
|---------|-----------------------|------------------|
| Admin   | admin                 | password         |
| Officer | officer1 to officer5  | same as username |
| Warden  | warden1 to warden5    | same as username |

---

## Module Access

| Module                  | Admin | Officer | Warden |
|-------------------------|-------|---------|--------|
| Dashboard               |  Yes  |   Yes   |  Yes   |
| View Prisoners          |  Yes  |   Yes   |  Yes   |
| Add Prisoner            |  Yes  |   Yes   |  No    |
| Update Prisoner Status  |  Yes  |   Yes   |  No    |
| Update Release Date     |  Yes  |   Yes   |  No    |
| Transfer Section        |  Yes  |   No    |  Yes   |
| Crime Records + IPC     |  Yes  |   Yes   |  Yes   |
| Add IPC to Prisoner     |  Yes  |   Yes   |  No    |
| Prison Sections         |  Yes  |   Yes   |  Yes   |
| Visitor Logs            |  Yes  |   Yes   |  Yes   |
| Register Visitor        |  Yes  |   Yes   |  No    |
| Manage Officers/Wardens |  Yes  |   No    |  No    |
| Deleted Wardens Archive |  Yes  |   No    |  No    |

---

## How POST Routing Works

All forms POST to index.php with a hidden `_action` field:

| _action  | Handler File                         |
|----------|--------------------------------------|
| login    | src/includes/auth/login_handler.php  |
| prisoner | src/includes/database/prisoner.php   |
| staff    | src/includes/database/staff.php      |
| visitor  | src/includes/database/visitor.php    |

All handlers use redirect-after-post to prevent form resubmission.

---

## Production Checklist

- Change all demo passwords before going live
- Set DEBUG_MODE = false in config/config.php
- Enable HTTPS
- Make logs/ directory writable but not web-accessible
- Review CSP headers in .htaccess
