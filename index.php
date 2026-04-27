<?php
header('Content-Type: application/json');

// --- SETTINGS ---
$interval = 1800; // 1800 seconds = 30 Minute
$salt = "INDRA_VARMA_SECRET_786"; // Ise badalna mat, ye security hai
// ----------------

// Time-based token generation
$timestamp = floor(time() / $interval);
$generated_key = substr(md5($timestamp . $salt), 0, 8); // 8 characters ki key

// Response
echo json_encode([
    "status" => "success",
    "current_key" => strtoupper($generated_key),
    "valid_for_minutes" => 30,
    "msg" => "Indrajeet Varma Security System"
]);
?>
