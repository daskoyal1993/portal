<?php
// Base URL
    $baseUrl = "your site url";
// Database credentials
$dbConfig = [
    'host'     => 'localhost',
    'username' => 'your db username',
    'password' => 'your db password',
    'dbname'   => 'your db name'
];
// DB connection using mysqli
$connection = mysqli_connect(
    $dbConfig['host'],
    $dbConfig['username'],
    $dbConfig['password'],
    $dbConfig['dbname']
);
// Handle connection error
if (!$connection) {
    die("DB Connection failed: " . mysqli_connect_error());
}
// Flexible variable naming
$conn = $connection;
$con  = $connection;
// define('DB_CONN', $connection);
// Site settings
$siteSettings = [
    'siteName'    => 'RX Health',
    'logo'        =>  '/images/logo2.png?v=' . time(),
    'favicon' => '/images/favicon.png?v=' . time(),
    'defaultMeta' => [
        'title'       => 'RX Health',
        'description' => 'RX Health provides secure, affordable healthcare solutions.',
        'keywords'    => 'rx, health, online pharmacy, healthcare'
    ],
    'pages' => [
        'login' => [
            'title'       => 'Login - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'signup' => [
            'title'       => 'Sign Up - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'customer support dashboard' => [
            'title'       => 'Dashboard - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'dashboard' => [
            'title'       => 'Dashboard - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'user profile' => [
            'title'       => 'Account Management Page - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
         'admin dashboard' => [
            'title'       => 'Admin Dashboard - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'user sign up' => [
            'title'       => 'User Registration - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'provider sign up' => [
            'title'       => 'Provider Registration - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'assign provider' => [
            'title'       => 'Assign Provider - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'provider list' => [
            'title'       => 'Provider list  - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
        'manage medication' => [
            'title'       => 'Manage Medications - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
         'doctor dashboard' => [
            'title'       => 'Doctor Dashboard - RX Health',
            'description' => 'Your trusted source for healthcare online.',
            'keywords'    => 'home, rx health, medicine'
        ],
    ]
];
