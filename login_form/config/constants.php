<?php
/* ===============================
   APPLICATION CONSTANTS
================================ */

// Base URL (change if hosting path changes)
define("BASE_URL", "http://localhost/login_form/");

// Application Name
define("APP_NAME", "SpaceECE – Milestone Tracker");


/* ===============================
   DATABASE CONSTANTS
================================ */
define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "milestone_tracker");


/* ===============================
   AUTH & SECURITY
================================ */

// Password reset token expiry (in minutes)
define("RESET_TOKEN_EXPIRY", 30);

// Default user role
define("DEFAULT_ROLE", "parent");


/* ===============================
   PATH CONSTANTS
================================ */

// Root path
define("ROOT_PATH", $_SERVER["DOCUMENT_ROOT"] . "/login_form/");

// Assets
define("ASSETS_PATH", BASE_URL . "assets/");

// Uploads (future use)
define("UPLOAD_PATH", ROOT_PATH . "uploads/");


/* ===============================
   EMAIL CONFIG (FUTURE READY)
================================ */

// Change when using SMTP
define("MAIL_FROM", "no-reply@spaceece.com");
define("MAIL_FROM_NAME", "SpaceECE Support");


/* ===============================
   SESSION CONSTANTS
================================ */

define("SESSION_USER_ID", "user_id");
define("SESSION_ROLE", "role");
define("SESSION_NAME", "name");
