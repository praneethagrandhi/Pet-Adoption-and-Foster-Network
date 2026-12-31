<?php
require_once 'conn.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) { echo json_encode(array('error' => 'You must be logged in.')); exit; }

$petId = isset($_GET['pet_id']) ? (int)$_GET['pet_id'] : 0;
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT u.name, u.phone, p.owner_id FROM pets p JOIN users u ON u.user_id=p.owner_id WHERE p.pet_id=$petId AND p.listed_as='fostering'"));

if (!$row) echo json_encode(array('error' => 'Pet not found.'));
elseif ($row['owner_id'] == $_SESSION['user_id']) echo json_encode(array('error' => 'This is your own listing.'));
else echo json_encode(array('name' => htmlspecialchars($row['name']), 'phone' => htmlspecialchars($row['phone'])));
?>
