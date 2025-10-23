<?php
header('Content-Type: application/json');

// Replace this with your actual logic to fetch users from DB
require_once "dbConfig.php"; // or your own config
$customUser = load_all_custom_users(); // returns full user array

$term = isset($_POST['term']) ? strtolower(trim($_POST['term'])) : '';
$page = isset($_POST['page']) ? max(1, (int)$_POST['page']) : 1;
$perPage = 10;

// Filter logic
$filteredUsers = array_filter($customUser, function ($user) use ($term) {
   return $term === '' || 
          strpos(strtolower($user['name']), $term) !== false || 
          strpos(strtolower($user['email']), $term) !== false;
});

// Paginate
$totalUsers = count($filteredUsers);
$totalPages = max(1, ceil($totalUsers / $perPage));
$page = min($page, $totalPages);
$startIndex = ($page - 1) * $perPage;
$paginatedUsers = array_slice(array_values($filteredUsers), $startIndex, $perPage);

// Return JSON
echo json_encode([
   'users' => array_values($paginatedUsers),
   'totalPages' => $totalPages,
   'currentPage' => $page
]);
