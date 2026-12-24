<?php
/**
 * AJAX city list backend for Q14. Returns JSON list of cities for a country.
 */
header('Content-Type: application/json; charset=utf-8');

$locations = [
    'Nepal' => ['Kathmandu', 'Pokhara', 'Lalitpur', 'Bhaktapur', 'Biratnagar', 'Birgunj'],
    'India' => ['New Delhi', 'Mumbai', 'Bengaluru', 'Chennai', 'Kolkata', 'Hyderabad'],
    'China' => ['Beijing', 'Shanghai', 'Guangzhou', 'Shenzhen', 'Chengdu'],
    'Japan' => ['Tokyo', 'Osaka', 'Kyoto', 'Sapporo', 'Nagoya'],
    'United States' => ['New York', 'Los Angeles', 'Chicago', 'Houston', 'Seattle'],
    'United Kingdom' => ['London', 'Manchester', 'Birmingham', 'Edinburgh'],
    'Australia' => ['Sydney', 'Melbourne', 'Brisbane', 'Perth'],
];

$country = trim((string)($_GET['country'] ?? ''));
$cities = $locations[$country] ?? [];

echo json_encode([
    'country' => $country,
    'cities' => $cities,
    'count' => count($cities),
]);
