<?php
require_once 'conn.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=adopt.php");
    exit;
}

$myId = $_SESSION['user_id'];
$msg = "";
if (isset($_GET['success'])) $msg = '<div class="alert alert-success">Pet listed successfully!</div>';
if (isset($_GET['deleted'])) $msg = '<div class="alert alert-success">Listing removed.</div>';
if (isset($_GET['error']))   $msg = '<div class="alert alert-error">' . htmlspecialchars($_GET['error']) . '</div>';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $petId = (int)$_POST['pet_id'];
    $res = mysqli_query($conn, "SELECT owner_id FROM pets WHERE pet_id=$petId");
    $row = mysqli_fetch_assoc($res);
    if ($row && $row['owner_id'] == $myId) {
        mysqli_query($conn, "DELETE FROM pets WHERE pet_id=$petId");
        header("Location: adopt.php?deleted=1");
        exit;
    }
}

$adminResult = mysqli_query($conn, "SELECT name, phone, email FROM users WHERE role='admin' LIMIT 3");

$species = isset($_GET['species']) ? mysqli_real_escape_string($conn, $_GET['species']) : '';
$gender  = isset($_GET['gender'])  ? mysqli_real_escape_string($conn, $_GET['gender'])  : '';
$search  = isset($_GET['search'])  ? mysqli_real_escape_string($conn, $_GET['search'])  : '';
$mine    = isset($_GET['mine']) && $_GET['mine'] == '1';

$sql = "SELECT p.*, (SELECT COUNT(*) FROM medical_records m WHERE m.pet_id=p.pet_id) AS record_count
        FROM pets p WHERE p.listed_as='adoption' AND p.status IN ('available','pending')";
if ($species != '') $sql .= " AND p.species='$species'";
if ($gender != '')  $sql .= " AND p.gender='$gender'";
if ($search != '')  $sql .= " AND (p.name LIKE '%$search%' OR p.breed LIKE '%$search%')";
if ($mine)          $sql .= " AND p.owner_id=$myId";
$sql .= " ORDER BY p.pet_id DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Adopt a Pet - PAW NETWORK</title>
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
        <a href="adopt.php" class="active">Adopt a Pet</a>
        <a href="about_us.php">About Us</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') { ?>
            <a href="admin.php">Admin</a>
        <?php } ?>
    </div>
    <div class="nav-auth">
        <span class="nav-username">Hi, <?php echo htmlspecialchars($_SESSION['name']); ?></span>
        <a href="logout.php"><button id="login">LOGOUT</button></a>
    </div>
</div>

<?php echo $msg; ?>

<div class="page-hero">
    <div class="page-hero-text">
        <h1>Adopt a Pet</h1>
        <p>Find your perfect companion and give them a forever home.</p>
    </div>
    <button class="btn-sm btn-sm-black" onclick="openModal('listPetModal')">+ List a Pet for Adoption</button>
</div>

<div class="content-card">
    <form method="GET" action="adopt.php">
        <div class="filter-row">
            <select name="species">
                <option value="">All Species</option>
                <option value="Dog"   <?php if ($species=='Dog') echo 'selected'; ?>>Dog</option>
                <option value="Cat"   <?php if ($species=='Cat') echo 'selected'; ?>>Cat</option>
                <option value="Other" <?php if ($species=='Other') echo 'selected'; ?>>Other</option>
            </select>
            <select name="gender">
                <option value="">All Genders</option>
                <option value="Male"   <?php if ($gender=='Male') echo 'selected'; ?>>Male</option>
                <option value="Female" <?php if ($gender=='Female') echo 'selected'; ?>>Female</option>
            </select>
            <input type="text" name="search" placeholder="Search name or breed..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn-filter btn-sm">Search</button>
            <a href="adopt.php"><button type="button" class="btn-filter-clear btn-sm">Clear</button></a>
            <a href="adopt.php?mine=<?php echo $mine ? '0' : '1'; ?>">
                <button type="button" class="btn-toggle-mine btn-sm <?php if ($mine) echo 'active-toggle'; ?>">My Listings</button>
            </a>
        </div>
    </form>

    <div class="table-wrapper">
        <table class="pet-table">
            <thead>
                <tr>
                    <th>Photo</th><th>Name</th><th>Species</th><th>Breed</th><th>Age</th><th>Gender</th><th>Medical Records</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($result) == 0) { ?>
                <tr><td colspan="8" class="table-empty">No pets are currently listed for adoption.</td></tr>
            <?php } else { while ($pet = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><img src="<?php echo htmlspecialchars($pet['photo_url']); ?>" class="pet-thumb"></td>
                    <td><?php echo htmlspecialchars($pet['name']); ?></td>
                    <td><?php echo htmlspecialchars($pet['species']); ?></td>
                    <td><?php echo htmlspecialchars($pet['breed']); ?></td>
                    <td><?php echo $pet['age']; ?> yr</td>
                    <td><?php echo htmlspecialchars($pet['gender']); ?></td>
                    <td>
                        <?php if ($pet['record_count'] > 0) { ?>
                            <a href="medical.php?pet_id=<?php echo $pet['pet_id']; ?>">
                                <button class="btn-sm btn-sm-outline">View (<?php echo $pet['record_count']; ?>)</button>
                            </a>
                        <?php } else { ?>
                            <span style="font-size:13px;color:#aaa;">No records yet</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php if ($pet['owner_id'] == $myId) { ?>
                            <span class="your-listing-label">Your listing</span>
                            <form method="POST" style="display:inline;margin-left:8px;" onsubmit="return confirm('Remove this listing?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="pet_id" value="<?php echo $pet['pet_id']; ?>">
                                <button type="submit" class="btn-sm btn-sm-danger">Delete</button>
                            </form>
                        <?php } else { ?>
                            <button class="btn-sm btn-sm-black" onclick="showAdmin(<?php echo $pet['pet_id']; ?>, '<?php echo htmlspecialchars($pet['name'], ENT_QUOTES); ?>')">Contact Admin to Adopt</button>
                        <?php } ?>
                    </td>
                </tr>
            <?php } } ?>
            </tbody>
        </table>
    </div>
</div>

<div class="about" style="margin-top:0;"><hr><div class="contact"><h2>Contact Us</h2><p>gmail@gmail.com</p><p>+91 9876543210</p></div></div>

<div class="modal-overlay" id="adminContactModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('adminContactModal')">&times;</button>
        <h3>Contact Administrator</h3>
        <p id="adminPetInfo" style="font-size:14px;color:#555;"></p>
        <?php while ($admin = mysqli_fetch_assoc($adminResult)) { ?>
        <div class="contact-info-box" style="margin-bottom:10px;">
            <strong>Name:</strong> <?php echo htmlspecialchars($admin['name']); ?><br>
            <strong>Phone:</strong> <?php echo htmlspecialchars($admin['phone']); ?><br>
            <strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?>
        </div>
        <?php } ?>
        <p class="modal-note">Our administrator will contact the pet's owner on your behalf. Please mention the pet name and ID.</p>
    </div>
</div>

<div class="modal-overlay" id="listPetModal">
    <div class="modal-box">
        <button class="modal-close" onclick="closeModal('listPetModal')">&times;</button>
        <h3>List a Pet for Adoption</h3>
        <form method="POST" action="post_pet.php" class="modal-form">
            <input type="hidden" name="listed_as" value="adoption">
            <input type="hidden" name="redirect" value="adopt.php">
            <label>Pet Name *</label><input type="text" name="pet_name" required>
            <label>Species *</label>
            <select name="species" required><option value="">Select...</option><option>Dog</option><option>Cat</option><option>Other</option></select>
            <label>Breed *</label><input type="text" name="breed" required>
            <label>Age (years) *</label><input type="number" name="age" required min="0" max="30">
            <label>Gender *</label>
            <select name="gender" required><option value="">Select...</option><option>Male</option><option>Female</option></select>
            <label>Photo URL *</label><input type="url" name="photo_url" placeholder="https://..." required>
            <div class="section-label">Medical Info (optional)</div>
            <div id="medRecordsBox">
                <div class="med-row">
                    <label>Vet Name</label><input type="text" name="vet_name[]">
                    <label>Notes</label><textarea name="med_notes[]" rows="3"></textarea>
                </div>
            </div>
            <button type="button" class="btn-sm btn-sm-outline" style="margin-top:10px;" onclick="addMedRow()">+ Add Another Medical Record</button>
            <button type="submit" class="btn-primary">Submit Listing</button>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function addMedRow() {
    var box = document.getElementById('medRecordsBox');
    var div = document.createElement('div');
    div.style.marginTop = '12px';
    div.style.borderTop = '1px solid #eee';
    div.style.paddingTop = '8px';
    div.innerHTML = '<label>Vet Name</label><input type="text" name="vet_name[]"><label>Notes</label><textarea name="med_notes[]" rows="3"></textarea>';
    box.appendChild(div);
}

function showAdmin(id, name) {
    document.getElementById('adminPetInfo').textContent = 'Enquiring about: ' + name + ' (ID: #' + id + ')';
    openModal('adminContactModal');
}
</script>
</body>
</html>
