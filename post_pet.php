<?php
require_once 'conn.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header("Location: home.php"); exit; }

$petName  = mysqli_real_escape_string($conn, $_POST['pet_name']);
$species  = mysqli_real_escape_string($conn, $_POST['species']);
$breed    = mysqli_real_escape_string($conn, $_POST['breed']);
$age      = (int)$_POST['age'];
$gender   = mysqli_real_escape_string($conn, $_POST['gender']);
$photoUrl = mysqli_real_escape_string($conn, $_POST['photo_url']);
$listedAs = mysqli_real_escape_string($conn, $_POST['listed_as']);
$redirect = $_POST['redirect'];
$ownerId  = $_SESSION['user_id'];

if (!$petName || !$species || !$breed || !$gender || !$photoUrl || !$listedAs) {
    header("Location: $redirect?error=" . urlencode("Please fill all required fields."));
    exit;
}

mysqli_query($conn, "INSERT INTO pets (name, species, breed, age, gender, photo_url, status, listed_as, owner_id)
    VALUES ('$petName','$species','$breed',$age,'$gender','$photoUrl','available','$listedAs',$ownerId)");

$newPetId = mysqli_insert_id($conn);
$vets = isset($_POST['vet_name']) && is_array($_POST['vet_name']) ? $_POST['vet_name'] : array();
$notesList = isset($_POST['med_notes']) && is_array($_POST['med_notes']) ? $_POST['med_notes'] : array();
$recNo = 1;
for ($i = 0; $i < count($vets); $i++) {
    $v = trim($vets[$i]);
    $n = isset($notesList[$i]) ? trim($notesList[$i]) : '';
    if ($v != '' && $n != '') {
        $vEsc = mysqli_real_escape_string($conn, $v);
        $nEsc = mysqli_real_escape_string($conn, $n);
        mysqli_query($conn, "INSERT INTO medical_records (pet_id, record_no, vet_name, notes) VALUES ($newPetId, $recNo, '$vEsc', '$nEsc')");
        $recNo++;
    }
}

header("Location: $redirect?success=1");
exit;
?>
