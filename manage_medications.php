<?php

//ID from the beluga_user_info table
require_once 'config/config.php';

$currentPage = 'manage medication'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pharmacy_name'])) {
    $pharmacy = $_POST['pharmacy_name'];
    $medication = $_POST['medication_name'];
    $strength = $_POST['strength'];
    $variant = $_POST['variant'];
    $isStarter = isset($_POST['is_starter_dose']) ? 1 : 0;

    // Step 1: Check if a NULL medication_name already exists for this pharmacy
    $checkStmt = $con->prepare("SELECT id FROM beluga_custom_pharmacy WHERE pharmacy_name = ? AND medication_name IS NULL LIMIT 1");
    $checkStmt->bind_param("s", $pharmacy);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result && $result->num_rows > 0) {
        // Row with NULL medication_name exists → UPDATE
        $row = $result->fetch_assoc();
        $idToUpdate = $row['id'];

        $updateStmt = $con->prepare("
            UPDATE beluga_custom_pharmacy 
            SET medication_name = ?, strength = ?, variant = ?, is_starter_dose = ? 
            WHERE id = ?
        ");
        $updateStmt->bind_param("sssii", $medication, $strength, $variant, $isStarter, $idToUpdate);
        $updateStmt->execute();
    } else {
        // No row → INSERT new one
        $insertStmt = $con->prepare("
            INSERT INTO beluga_custom_pharmacy 
            (pharmacy_name, medication_name, strength, variant, is_starter_dose) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $insertStmt->bind_param("ssssi", $pharmacy, $medication, $strength, $variant, $isStarter);
        $insertStmt->execute();
    }

    http_response_code(200); // Success
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_pharmacy_name'])) {
    $newPharmacy = trim($_POST['new_pharmacy_name']);

    if (!empty($newPharmacy)) {

        //mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        // Escape the input to prevent SQL injection
        $newPharmacyEscaped = $con->real_escape_string($newPharmacy);
        $query = "
            INSERT INTO beluga_custom_pharmacy 
            (pharmacy_name, medication_name, strength, quantity, is_starter_dose, variant) 
            VALUES ('$newPharmacyEscaped', NULL, NULL, NULL, 0, NULL)
        ";

        if (!$con->query($query)) {
            http_response_code(500);
            die("Query failed: " . $con->error . " | SQL: " . $query);
        }

        http_response_code(200);
        echo "Query executed with value: " . htmlspecialchars($newPharmacy);
    } else {
        http_response_code(400);
        echo "Pharmacy name required";
    }
    exit;
}
// Handle deletion if ?delete=ID is passed via POST (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = intval($_POST['delete_id']);
    $stmt = $con->prepare("DELETE FROM beluga_custom_pharmacy WHERE id = ?");
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_field'], $_POST['edit_id'], $_POST['edit_value'])) {
    $field = $_POST['edit_field'];
    $id = intval($_POST['edit_id']);
    $value = trim($_POST['edit_value']);
    // Only allow specific fields to be edited
    $allowedFields = ['pharmacy', 'medication', 'strength'];
    $dbFields = [
        'pharmacy' => 'pharmacy_name',
        'medication' => 'medication_name',
        'strength' => 'strength'
    ];
    if (in_array($field, $allowedFields)) {
        $dbField = $dbFields[$field];
        $stmt = $con->prepare("UPDATE beluga_custom_pharmacy SET $dbField = ? WHERE id = ?");
        $stmt->bind_param("si", $value, $id);
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'DB error']);
        }
        exit;
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid field']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= htmlspecialchars($title) ?></title>
      <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
      <link rel="icon" type="image/png" href="<?= $favicon ?>" />
    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->
    <!-- DataTables CSS -->
     <link rel="stylesheet" media="screen" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css" />
      <link rel="stylesheet" media="all" href="css/account_management-0bfb9ab6801ab6c543ec322899943d45d2e752d56e04440de3fa87c2d8fca7a5.css" />
      <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=3.23" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
      <link rel="stylesheet" href="css/universal.css?29432359.32">
      <style>
        .col-md-4.mb-2 {
                margin-bottom: 10px;
                margin-top: 10px;
            }
        #members-portal .container{
            background:#fff!important;
        }
        button.btn.btn-outline-primary.btn-sm {
            background: #39A6FF !important;
        }
        button.btn.btn-outline-success.btn-sm {
            background:rgb(169, 231, 165) !important;
        }

        #members-portal .container{
            color:#000!important;
        }
        #members-portal .account_mgmt_navbar .main-header {
            padding: 20px 0 20px !important;
        }
        #members-portal .account_mgmt_navbar .main-header .navbar-toggle .icon-bar {
            background: #000;
        }
        #members-portal {
            background: #fff !important;
        }
        @media (max-width: 767px) {
            #members-portal .account_mgmt_navbar .main-header .nav.navbar-nav.navbar-right .nav-link {
                color: #fff !important;
            }
        }
        </style>
</head>
<body class="bg-light p-4" id="members-portal">
<header id="header" data-hook>
               <style>
                  #header, #spree-header {
                    margin: 0px!important;
                    padding: 0px!important;
                  }
                  #spree-header {
                    margin-bottom: 20px!important;
                  }
               </style>
               <nav class="account_mgmt_navbar navbar navbar-default">
                  <div class="container-fluid" style="max-width: 960px;">
                     <div class="main-header">
                        <div class="navbar-header">
                           <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#AmNavbar">
                           <span class="icon-bar"></span>
                           <span class="icon-bar"></span>
                           <span class="icon-bar"></span>
                           </button>
                           <div>
                              <img class="logo-p" src="<?= $logo ?>" alt="logo" style="max-width:150px;">
                              <div class="nav-header-mobile flex-align-center">
                                 <img style="max-width: 100px;margin-left:1px;" class="logo-p-mobile" src="<?= $logo ?>" alt="logo">
                              </div>
                           </div>
                        </div>
                        <div class="collapse navbar-collapse" id="AmNavbar">
                           <ul class="nav navbar-nav navbar-right">
                              <li>
                                 <!-- <a class="nav-link" href="/new">Home</a> -->
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/sign-up-user.php">Add New User</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/sign-up-provider.php">Add New Provider</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/admin_dashboard.php">Assign Provider</a>
                                    <!--<a class="nav-link" rel="nofollow" href="javascript:void(0)">Assign Doctor</a>-->
                              </li>
                                <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/provider_list.php">Provider List</a>
                              </li>
                                <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/manage_medications.php">Manage Medication</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" href="/dashboard.php">User Details</a>
                              </li>
                              <li class="show-t">
                                 <a class="nav-link" rel="nofollow" data-method="delete" href="/logout.php">Sign Out</a>
                              </li>
                           </ul>
                        </div>
                     </div>
                  </div>
               </nav>
            </header>
<div class="container">
    <!-- Toggle Button -->
<div class="mb-3" style="margin-left:10px;">
    <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#addMedicationForm" aria-expanded="false" aria-controls="addMedicationForm">
        + Add Medication
    </button>

    <!-- Add Pharmacy Button -->
    <button class="btn btn-outline-success btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#addPharmacyForm" aria-expanded="false" aria-controls="addPharmacyForm">
        + Add Pharmacy
    </button>
</div>


<!-- Collapsible Add Pharmacy Form -->
<div class="collapse" id="addPharmacyForm">
    <form method="POST" id="addPharmacyFormElement" class="card p-3 shadow-sm mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <input type="text" name="new_pharmacy_name" class="form-control form-control-sm" placeholder="Pharmacy Name" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_pharmacy" class="btn btn-sm btn-primary w-100">Add Pharmacy</button>
            </div>
        </div>
    </form>
</div>



<!-- Collapsible Form Panel -->
<div class="collapse" id="addMedicationForm">
    <?php
$variantOptions = [];
$result = $con->query("SELECT DISTINCT variant FROM beluga_custom_pharmacy WHERE variant IS NOT NULL AND variant != '' ORDER BY variant ASC");
while ($row = $result->fetch_assoc()) {
    $variantOptions[] = $row['variant'];
}

$pharmacyOptions = [];
$resultp = $con->query("SELECT DISTINCT pharmacy_name FROM beluga_custom_pharmacy WHERE pharmacy_name IS NOT NULL AND pharmacy_name != '' ORDER BY pharmacy_name ASC");
while ($row = $resultp->fetch_assoc()) {
    $pharmacyOptions[] = $row['pharmacy_name'];
}




?>
    <form method="POST" id="addMedForm" class="card p-3 shadow-sm mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-4 mb-2">
                <!-- <input type="text" name="pharmacy_name" class="form-control form-control-sm" placeholder="Pharmacy Name" required> -->
            
            <select name="pharmacy_name" class="form-select form-select-sm form-control" required>
                <option value="">-- Select Pharmacy --</option>
                <?php foreach ($pharmacyOptions as $p): ?>
                    <option value="<?= htmlspecialchars($p) ?>"><?= htmlspecialchars(ucfirst($p)) ?></option>
                <?php endforeach; ?>
            </select>
            
            </div>
            <div class="col-md-4 mb-2">
                <input type="text" name="medication_name" class="form-control form-control-sm" placeholder="Medication Name" required>
            </div>
            <div class="col-md-4 mb-2">
                <input type="text" name="strength" class="form-control form-control-sm" placeholder="Strength (e.g., 1mg/ml)" required>
            </div>
            <!-- <div class="col-md-4">
                <input type="text" name="quantity" class="form-control form-control-sm" placeholder="Quantity">
            </div> -->
            <div class="col-md-4">
               <select name="variant" class="form-select form-select-sm form-control" required>
                <option value="">-- Select Variant --</option>
                <?php foreach ($variantOptions as $v): ?>
                    <option value="<?= htmlspecialchars($v) ?>"><?= htmlspecialchars(ucfirst($v)) ?></option>
                <?php endforeach; ?>
            </select>
            </div>
            <div class="col-md-2 form-check mt-1">
                <input type="checkbox" name="is_starter_dose" value="1" class="form-check-input" id="starterCheck">
                <label for="starterCheck" class="form-check-label small">Starter Dose</label>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add_entry" class="btn btn-sm btn-primary w-100">Add Medication</button>
            </div>
        </div>
    </form>
</div>
    <h2 class="mb-3 text-center primary-text">Current Medications</h2>
    <div class="table-responsive">
        <table id="medTable" class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Pharmacy</th>
                    <th>Medication</th>
                    <th>Strength</th>
                    <!-- <th>Quantity</th> -->
                    <th>Starter Dose</th>
                    <th>Variant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
           $res = $con->query("SELECT * FROM beluga_custom_pharmacy ORDER BY id DESC");
while ($row = $res->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>" . htmlspecialchars($row['pharmacy_name']) . "
            <button class='btn btn-sm btn-link text-primary p-0 ms-2' 
                onclick='editField(\"pharmacy\", {$row['id']}, " . json_encode($row['pharmacy_name']) . ")'>
                ✏️
            </button>
        </td>
        <td>" . htmlspecialchars($row['medication_name']) . "
            <button class='btn btn-sm btn-link text-success p-0 ms-2' 
                onclick='editField(\"medication\", {$row['id']}, " . json_encode($row['medication_name']) . ")'>
                ✏️
            </button>
        </td>
        <td>" . htmlspecialchars($row['strength']) . "
            <button class='btn btn-sm btn-link text-warning p-0 ms-2' 
                onclick='editField(\"strength\", {$row['id']}, " . json_encode($row['strength']) . ")'>
                ✏️
            </button>
        </td>
        <td>" . ($row['is_starter_dose'] ? 'Yes' : 'No') . "</td>
        <td>" . htmlspecialchars($row['variant']) . "</td>
        <td>
            <button class='btn btn-sm btn-danger' onclick='confirmDelete({$row['id']})'>Delete</button>
        </td>
    </tr>";
}
            ?>
            </tbody>
        </table>
    </div>
</div>
<?php
include('footer.php');
?>
<!-- JS Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Add this inside <head> -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $('#medTable').DataTable({
            responsive: true,
            order: [] // disables initial sort
        });

 // When Add Medication button is clicked, hide Add Pharmacy form
    $('[data-bs-target="#addMedicationForm"]').on('click', function () {
        $('#addPharmacyForm').collapse('hide');
    });

    // When Add Pharmacy button is clicked, hide Add Medication form
    $('[data-bs-target="#addPharmacyForm"]').on('click', function () {
        $('#addMedicationForm').collapse('hide');
    });

    });
</script>
<script>

function confirmDelete(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This entry will be permanently deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, delete it!',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'POST',
                url: '', // same page
                data: { delete_id: id },
                success: function(response) {
                    const res = JSON.parse(response);
                    if (res.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: 'Medication has been removed.',
                            timer: 1000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', 'Could not delete entry.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                }
            });
        }
    });
}
</script>
<script>
$('#addMedForm').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: '', // same page
        data: $(this).serialize(),
        success: function(response) {
            Swal.fire({
                icon: 'success',
                title: 'Medication Added',
                showConfirmButton: false,
                timer: 1200
            }).then(() => {
                location.reload(); // Reload to show updated table
            });
        },
        error: function() {
            Swal.fire({
                icon: 'error',
                title: 'Something went wrong!',
                text: 'Please try again.'
            });
        }
    });
});

$('#addPharmacyFormElement').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
        type: 'POST',
        url: '', // same page
        data: $(this).serialize(),
        success: function(response) {
            console.log("Server response:", response);
            Swal.fire({
                icon: 'success',
                title: 'Pharmacy Added',
                showConfirmButton: false,
                timer: 1200
            }).then(() => {
                location.reload();
            });
        },
        error: function(xhr, status, error) {
            console.error("AJAX error:", error);
            console.error("Server response:", xhr.responseText); // <- SHOWS PHP ERROR
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                html: `<pre style="text-align:left">${xhr.responseText}</pre>`
            });
        }
    });
});





</script>
<script>
function editField(field, id, currentValue) {
    const labelMap = {
        pharmacy: 'Pharmacy Name',
        medication: 'Medication Name',
        strength: 'Strength'
    };
    Swal.fire({
        title: `Edit ${labelMap[field]}`,
        input: 'text',
        inputValue: currentValue,
        showCancelButton: true,
        confirmButtonText: 'Update',
        preConfirm: (value) => {
            if (!value) {
                Swal.showValidationMessage('Value cannot be empty');
            }
            return value;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '', // Same page
                type: 'POST',
                data: {
                    edit_field: field,
                    edit_id: id,
                    edit_value: result.value
                },
                success: function(res) {
                    try {
                        const response = JSON.parse(res);
                        if (response.status === 'success') {
                            Swal.fire('Updated!', 'Field updated successfully.', 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            throw new Error(response.message);
                        }
                    } catch (err) {
                        Swal.fire('Error', err.message || 'Unexpected response', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to update field.', 'error');
                }
            });
        }
    });
}
$('.navbar-toggle').click(function(){
    	$('#AmNavbar').toggleClass('collapse')
    })
</script>
</body>
</html>
