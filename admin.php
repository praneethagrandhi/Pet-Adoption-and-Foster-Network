<?php
require_once 'conn.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=admin.php");
    exit;
}
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: home.php");
    exit;
}

$adminId = $_SESSION['user_id'];
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $petId = isset($_POST['pet_id']) ? (int)$_POST['pet_id'] : 0;

    if ($action == 'adopt' && $petId > 0) {
        $by = (int)$_POST['adopted_by'];
        $price = (float)$_POST['adopt_price'];
        $date = mysqli_real_escape_string($conn, $_POST['adopt_date']);
        mysqli_query($conn, "DELETE FROM fosters WHERE pet_id=$petId");
        mysqli_query($conn, "DELETE FROM adoptions WHERE pet_id=$petId");
        mysqli_query($conn, "INSERT INTO adoptions (adopt_date, adoption_price, pet_id, adopted_by, approved_by) VALUES ('$date', $price, $petId, $by, $adminId)");
        mysqli_query($conn, "UPDATE pets SET status='adopted', listed_as='adoption' WHERE pet_id=$petId");
        $msg = '<div class="alert alert-success">Adoption recorded.</div>';
    } elseif ($action == 'foster' && $petId > 0) {
        $by = (int)$_POST['fostered_by'];
        $fee = (float)$_POST['foster_fee'];
        $s = mysqli_real_escape_string($conn, $_POST['start_date']);
        $e = mysqli_real_escape_string($conn, $_POST['end_date']);
        mysqli_query($conn, "DELETE FROM adoptions WHERE pet_id=$petId");
        mysqli_query($conn, "DELETE FROM fosters WHERE pet_id=$petId");
        mysqli_query($conn, "INSERT INTO fosters (start_date, end_date, foster_fee, pet_id, fostered_by) VALUES ('$s', '$e', $fee, $petId, $by)");
        mysqli_query($conn, "UPDATE pets SET status='fostered', listed_as='fostering' WHERE pet_id=$petId");
        $msg = '<div class="alert alert-success">Foster placement recorded.</div>';
    } elseif ($action == 'medical' && $petId > 0) {
        $vet = mysqli_real_escape_string($conn, $_POST['vet_name']);
        $notes = mysqli_real_escape_string($conn, $_POST['med_notes']);
        $row = mysqli_fetch_row(mysqli_query($conn, "SELECT COALESCE(MAX(record_no),0)+1 FROM medical_records WHERE pet_id=$petId"));
        $nextNo = $row[0];
        mysqli_query($conn, "INSERT INTO medical_records (pet_id, record_no, vet_name, notes) VALUES ($petId, $nextNo, '$vet', '$notes')");
        $msg = '<div class="alert alert-success">Medical record added.</div>';
    } elseif ($action == 'delete' && $petId > 0) {
        mysqli_query($conn, "DELETE FROM pets WHERE pet_id=$petId AND status IN ('available','pending')");
        $msg = '<div class="alert alert-success">Listing removed.</div>';
    }
}

$pets = mysqli_query($conn, "SELECT p.*, u.name AS owner_name, u.phone AS owner_phone FROM pets p JOIN users u ON u.user_id=p.owner_id ORDER BY p.status ASC, p.pet_id DESC");

$usersRes = mysqli_query($conn, "SELECT user_id, name FROM users WHERE role='user' ORDER BY name");
$users = array();
while ($u = mysqli_fetch_assoc($usersRes)) {
    $users[] = $u;
}

$report = mysqli_query($conn, "SELECT a.*, p.name AS pet_name, u1.name AS adopted_by_name, u2.name AS approved_by_name FROM adoptions a JOIN pets p ON p.pet_id=a.pet_id JOIN users u1 ON u1.user_id=a.adopted_by JOIN users u2 ON u2.user_id=a.approved_by ORDER BY a.adopt_date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - PAW NETWORK</title>
    <link rel="stylesheet" href="main.css">
    <link rel="stylesheet" href="pages.css">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="navbar">
    <h2><a href="home.php" style="text-decoration:none;color:inherit;"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><circle cx="11" cy="4" r="2"/><circle cx="18" cy="8" r="2"/><circle cx="20" cy="16" r="2"/><path d="M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z"/></svg> PAW NETWORK</a></h2>
    <div class="pages">
        <a href="home.php">Home</a>
        <a href="foster.php">Foster</a>
        <a href="adopt.php">Adopt a Pet</a>
        <a href="about_us.php">About Us</a>
        <a href="admin.php" class="active">Admin</a>
    </div>
    <div class="nav-auth">
        <span class="nav-username">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="logout.php"><button id="login">LOGOUT</button></a>
    </div>
</div>

<?php echo $msg; ?>

<div class="page-hero">
    <div class="page-hero-text"><h1>Admin Dashboard</h1><p>Manage listings, adoptions, fosters, and medical records.</p></div>
</div>

<div class="admin-section">
    <h3>All Pet Listings</h3>
    <div class="table-wrapper">
        <table class="pet-table">
            <thead><tr><th>ID</th><th>Name</th><th>Species</th><th>Breed</th><th>Owner</th><th>Phone</th><th>Listed As</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php while ($p = mysqli_fetch_assoc($pets)) { ?>
            <tr>
                <td>#<?php echo $p['pet_id']; ?></td>
                <td><?php echo htmlspecialchars($p['name']); ?></td>
                <td><?php echo htmlspecialchars($p['species']); ?></td>
                <td><?php echo htmlspecialchars($p['breed']); ?></td>
                <td><?php echo htmlspecialchars($p['owner_name']); ?></td>
                <td><?php echo htmlspecialchars($p['owner_phone']); ?></td>
                <td><?php echo $p['listed_as']; ?></td>
                <td><span class="badge badge-<?php echo $p['status']; ?>"><?php echo $p['status']; ?></span></td>
                <td style="white-space:nowrap;">
                    <button class="btn-sm btn-sm-outline" onclick="openMedModal(<?php echo $p['pet_id']; ?>,'<?php echo htmlspecialchars($p['name'],ENT_QUOTES); ?>')">+ Medical</button>
                    <?php if ($p['status']=='available' || $p['status']=='pending') { ?>
                    <button class="btn-sm btn-sm-black" onclick="openAdoptModal(<?php echo $p['pet_id']; ?>,'<?php echo htmlspecialchars($p['name'],ENT_QUOTES); ?>')">Mark Adopted</button>
                    <button class="btn-sm btn-sm-outline" onclick="openFosterModal(<?php echo $p['pet_id']; ?>,'<?php echo htmlspecialchars($p['name'],ENT_QUOTES); ?>')">Record Foster</button>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Remove this listing?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="pet_id" value="<?php echo $p['pet_id']; ?>">
                        <button type="submit" class="btn-sm btn-sm-danger">Remove</button>
                    </form>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="admin-section">
    <h3>Adoption Records</h3>
    <?php if (mysqli_num_rows($report) == 0) { ?>
        <p style="color:#888;font-style:italic;">No adoptions recorded yet.</p>
    <?php } else { ?>
    <div class="table-wrapper">
        <table class="pet-table">
            <thead><tr><th>#</th><th>Pet</th><th>Adopted By</th><th>Date</th><th>Price (Rs.)</th><th>Approved By</th></tr></thead>
            <tbody>
            <?php while ($ar = mysqli_fetch_assoc($report)) { ?>
            <tr>
                <td><?php echo $ar['adopt_id']; ?></td>
                <td><?php echo htmlspecialchars($ar['pet_name']); ?></td>
                <td><?php echo htmlspecialchars($ar['adopted_by_name']); ?></td>
                <td><?php echo $ar['adopt_date']; ?></td>
                <td>Rs. <?php echo number_format($ar['adoption_price'], 2); ?></td>
                <td><?php echo htmlspecialchars($ar['approved_by_name']); ?></td>
            </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <?php } ?>
</div>

<div class="about" style="margin-top:0;"><hr><div class="contact"><h2>Contact Us</h2><p>gmail@gmail.com</p><p>+91 9876543210</p></div></div>

<div class="modal-overlay" id="adoptModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('adoptModal')">&times;</button>
        <h3>Record Adoption</h3><p id="adoptPetLabel" style="font-size:14px;color:#555;"></p>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="adopt"><input type="hidden" name="pet_id" id="adoptPetId">
            <label>Adopted By *</label>
            <select name="adopted_by" required><option value="">Select user...</option><?php foreach ($users as $u) { ?><option value="<?php echo $u['user_id']; ?>"><?php echo htmlspecialchars($u['name']); ?></option><?php } ?></select>
            <label>Adoption Date *</label><input type="date" name="adopt_date" value="<?php echo date('Y-m-d'); ?>" required>
            <label>Price (Rs.)</label><input type="number" name="adopt_price" value="0" min="0" step="0.01">
            <button type="submit" class="btn-primary">Confirm Adoption</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="fosterModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('fosterModal')">&times;</button>
        <h3>Record Foster Placement</h3><p id="fosterPetLabel" style="font-size:14px;color:#555;"></p>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="foster"><input type="hidden" name="pet_id" id="fosterPetId">
            <label>Fostered By *</label>
            <select name="fostered_by" required><option value="">Select user...</option><?php foreach ($users as $u) { ?><option value="<?php echo $u['user_id']; ?>"><?php echo htmlspecialchars($u['name']); ?></option><?php } ?></select>
            <label>Start Date *</label><input type="date" name="start_date" value="<?php echo date('Y-m-d'); ?>" required>
            <label>End Date *</label><input type="date" name="end_date" required>
            <label>Foster Fee (Rs.)</label><input type="number" name="foster_fee" value="0" min="0" step="0.01">
            <button type="submit" class="btn-primary">Confirm Foster</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="medModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('medModal')">&times;</button>
        <h3>Add Medical Record</h3><p id="medPetLabel" style="font-size:14px;color:#555;"></p>
        <form method="POST" class="modal-form">
            <input type="hidden" name="action" value="medical"><input type="hidden" name="pet_id" id="medPetId">
            <label>Vet Name *</label><input type="text" name="vet_name" required>
            <label>Notes *</label><textarea name="med_notes" rows="4" required></textarea>
            <button type="submit" class="btn-primary">Add Record</button>
        </form>
    </div>
</div>

<script>
function closeModal(id) { document.getElementById(id).classList.remove('open'); }
function openAdoptModal(id, name) {
    document.getElementById('adoptPetId').value = id;
    document.getElementById('adoptPetLabel').textContent = 'Pet: ' + name + ' (#' + id + ')';
    document.getElementById('adoptModal').classList.add('open');
}
function openFosterModal(id, name) {
    document.getElementById('fosterPetId').value = id;
    document.getElementById('fosterPetLabel').textContent = 'Pet: ' + name + ' (#' + id + ')';
    document.getElementById('fosterModal').classList.add('open');
}
function openMedModal(id, name) {
    document.getElementById('medPetId').value = id;
    document.getElementById('medPetLabel').textContent = 'Pet: ' + name + ' (#' + id + ')';
    document.getElementById('medModal').classList.add('open');
}
</script>
</body>
</html>
