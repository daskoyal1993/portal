<?php
// Start the session
session_start();
// Check if the user is logged in
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] != true) {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Please login first"]);
    header("Location: /login.php");
    exit();
}
// Check user role, redirect if role is 'doc'
if ($_SESSION['currentUserData']['role'] == 'doc') {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only client has access."]);
    header("Location: /doctor.php");
    exit();
}
if ($_SESSION['currentUserData']['role'] == 'user') {
    $_SESSION['flashSession'] = json_encode(["type" => "error", "message" => "Only admin has access."]);
    header("Location: /login.php");
    exit();
}
// admin_dashboard.php
require_once 'config/config.php';

$currentPage = 'assign provider'; // or 'about', set dynamically

// Load meta tags
$title       = $siteSettings['pages'][$currentPage]['title'] ?? $siteSettings['defaultMeta']['title'];
$description = $siteSettings['pages'][$currentPage]['description'] ?? $siteSettings['defaultMeta']['description'];
$keywords    = $siteSettings['pages'][$currentPage]['keywords'] ?? $siteSettings['defaultMeta']['keywords'];
$siteName    = $siteSettings['siteName'];
$logo        = $siteSettings['logo'];
$favicon     = $siteSettings['favicon'];
include('functions.php');
// Mapping of state abbreviations to full names
$stateMap = [
    "AL" => "ALABAMA",
    "AK" => "ALASKA",
    "AS" => "AMERICAN SAMOA",
    "AZ" => "ARIZONA",
    "AR" => "ARKANSAS",
    "CA" => "CALIFORNIA",
    "CO" => "COLORADO",
    "CT" => "CONNECTICUT",
    "DE" => "DELAWARE",
    "DC" => "DISTRICT OF COLUMBIA",
    "FL" => "FLORIDA",
    "GA" => "GEORGIA",
    "GU" => "GUAM",
    "HI" => "HAWAII",
    "ID" => "IDAHO",
    "IL" => "ILLINOIS",
    "IN" => "INDIANA",
    "IA" => "IOWA",
    "KS" => "KANSAS",
    "KY" => "KENTUCKY",
    "LA" => "LOUISIANA",
    "ME" => "MAINE",
    "MD" => "MARYLAND",
    "MA" => "MASSACHUSETTS",
    "MI" => "MICHIGAN",
    "MN" => "MINNESOTA",
    "MS" => "MISSISSIPPI",
    "MO" => "MISSOURI",
    "MT" => "MONTANA",
    "NE" => "NEBRASKA",
    "NV" => "NEVADA",
    "NH" => "NEW HAMPSHIRE",
    "NJ" => "NEW JERSEY",
    "NM" => "NEW MEXICO",
    "NY" => "NEW YORK",
    "NC" => "NORTH CAROLINA",
    "ND" => "NORTH DAKOTA",
    "MP" => "NORTHERN MARIANA ISLANDS",
    "OH" => "OHIO",
    "OK" => "OKLAHOMA",
    "OR" => "OREGON",
    "PA" => "PENNSYLVANIA",
    "PR" => "PUERTO RICO",
    "RI" => "RHODE ISLAND",
    "SC" => "SOUTH CAROLINA",
    "SD" => "SOUTH DAKOTA",
    "TN" => "TENNESSEE",
    "TX" => "TEXAS",
    "UT" => "UTAH",
    "VT" => "VERMONT",
    "VA" => "VIRGINIA",
    "VI" => "VIRGIN ISLANDS",
    "WA" => "WASHINGTON",
    "WV" => "WEST VIRGINIA",
    "WI" => "WISCONSIN",
    "WY" => "WYOMING"
];
// Fetch all unique states from patients
$statesQuery = "SELECT DISTINCT state FROM beluga_user_info WHERE role = 'user' order by state";
$statesResult = $con->query($statesQuery);
?>
<!DOCTYPE html>
<html lang="en">
   <!--<![endif]-->
   <head data-hook="inside_head">
      <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
      <meta charset="utf-8">
      <title><?= htmlspecialchars($title) ?></title>
      <link rel="icon" type="image/png" href="<?= $favicon ?>" />
      <meta content="text/html; charset=UTF-8" http-equiv="Content-Type" />
      <meta content="width=device-width, initial-scale=1.0, maximum-scale=1" name="viewport">
      <link rel="stylesheet" media="screen" href="css/all-763e2950b6538ba8e9ddd08c5b39517461914946967901c80b78ed18b1771f33.css" />
      <link rel="stylesheet" media="all" href="css/account_management-0bfb9ab6801ab6c543ec322899943d45d2e752d56e04440de3fa87c2d8fca7a5.css" />
      <link rel="stylesheet" media="screen" href="css/default.manifest-da80439264e6caad7bd5b45e19e8562a183832cacaded6d15f0052163ce56157.css?v=3.23" />
      <!-- <link rel="stylesheet" media="screen" href="css/awesome-bootstrap-checkbox-327c65b6a064499ce828b39b29f4987d36831e8117a159c72571ecb05a7d77c4.css" /> -->
      <link rel="stylesheet" media="screen" href="css/popup.css?v=13.23" />
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.3/moment.min.js"></script>
      <!-- Include CSS -->
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <!-- Include JS -->
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <!-- DataTables CSS -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
       <!-- DataTables JS -->
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        <link rel="stylesheet" href="css/universal.css?993.2659898">
      <style>
        .assignDoctorBtn {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .assignDoctorBtn:hover {
            background-color: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        #members-portal .container,#members-portal{
        	background: #fff !important;
        }
        #members-portal .account_mgmt_navbar .main-header {
		    padding: 20px 0 20px!important;
		}
        /* Modal container */
/* Modal container */
#questionaireModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);  /* Transparent overlay */
    z-index: 99999999999;
    justify-content: center;
    align-items: center;
    overflow: hidden;  /* Prevents body scroll while modal is open */
}
/* Modal content */
#questionaireModal > div {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    max-width: 600px;
    width: 100%;
    max-height: 90vh;  /* Limit the height to 90% of the viewport */
    overflow-y: auto;  /* Enable scrolling if content exceeds max height */
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
}
/* Optional: Style the close button */
#questionaireModal button {
    display: block;
    margin: 10px auto;
}
.message {
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
            color: #333;
}
form#stateForm {
    width: 100%;
    max-width: 450px;
    margin: 0 auto;
    display: flex;
    flex-flow: column;
    box-shadow: azure;
    box-shadow: -1px -4px 6px 0px #cacfd0;
    padding: 20px;
    border: 1px solid #dadada;
}
.for-sticky-footer{
  background:#fff;
}
div#result {
    margin-top: 50px;
}
select.doctorSelect {
    padding: 4px !important;
    margin-left: 30px;
}
#members-portal .account_mgmt_navbar .main-header .nav.navbar-nav.navbar-right .nav-link{
  color:#000!important;
}
#members-portal .account_mgmt_navbar.navbar.navbar-default{
  background: #fff!important;
}
#members-portal .account_mgmt_navbar .main-header .navbar-toggle .icon-bar{
  background: #000!important;
}
#editStatesModal .modal-content {
    position: fixed;
    top: 0;
    width: auto;
    height: auto;
    margin-left: auto;
    margin-right: auto;
    left: 0;
    right: 0;
    max-width: 300px;
    margin-top: 10%;
    padding: 10px;
    min-height: auto!important;
}
div#editStatesModal h2 {
    margin-top: 5px;
}
div#editStatesModal {
    background: #000000b0;
}
button#cancelStatesBtn,button#saveStatesBtn {
    border: None;
    background: #3498db;
    color: #fff;
    padding: 5px 10px 5px 10px;
    margin-top: 10px;
}
textarea.select2-search__field {
    border: none !important;
    padding: 0!important;
}
.primary-text {
    display: block;
    font-size: 28px;
    line-height: 146%;
    font-weight: 500;
    color: #222222;
}
@media(max-width:767px){
      .for-mobile-design{
        width: 100%;
          max-width: 90%;
          overflow: scroll;
          margin: 0 auto;
      }
      #members-portal .account_mgmt_navbar .main-header .nav.navbar-nav.navbar-right .nav-link{
              color:#fff!important;
            }
    }
 /* Table headers and cells */
        #doctorTable th, #doctorTable td {
            padding: 9px;
            border: 1px solid #ddd;
            overflow: hidden;  /*Prevent content from overflowing */
            text-overflow: ellipsis;  /*Add ellipsis for overflowing text */
            white-space: wrap; /* Prevent text wrapping */
            padding-left: 6px;
            padding-right: 6px;
            font-size: 12px;
        }
        /* Table headers and cells */
        #patientsTable
 th, #patientsTable
 td {
            padding: 9px;
            border: 1px solid #ddd;
            overflow: hidden;  /*Prevent content from overflowing */
            text-overflow: ellipsis;  /*Add ellipsis for overflowing text */
            white-space: wrap; /* Prevent text wrapping */
            padding-left: 6px;
            padding-right: 6px;
            font-size: 12px;
        }
    </style>
   </head>
<body class='one-col  users profile spree_users ' id="members-portal" data-hook="body">
<div class="for-sticky-footer">
         <div>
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
            <h1 class="primary-text">Assign Provider to Patients</h1>
            <div class="container" style="margin-top:20px;">
               <div class="row row-sm-no-padding for-mobile-design" data-hook>
                  <div id="content" class='col-sm-12 ' data-hook>
                     <div class="alert alert-success" style="display:none">Logged in successfully</div>
                     <div class="members-portal user-profile">
                        <section class="grid">
                           <div class="member-information">
    <!-- State Selection Form -->
    <form id="stateForm">
        <label for="state">Select a State:</label>
        <select name="state" id="state" class="form-control">
            <option value="">-- Select State --</option>
            <?php
            while ($stateRow = $statesResult->fetch_assoc()) {
                $abbr = strtoupper(trim($stateRow['state']));
                $fullName = isset($stateMap[$abbr]) ? $stateMap[$abbr] : $abbr;
                echo "<option value='{$stateRow['state']}'>{$fullName}</option>";
            }
            ?>
        </select>
        <input type="button" id="fetchData" value="Show Patients & Providers" class="btn btn-primary">
    </form>
    <!-- Result Section -->
    <div id="result"></div>
 </div>
<!-- Message Display Area -->
    <div class="message" id="message" style="display: none;"></div>
                        </section>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div>
         </div>
         <div>
            <div class="container">
               <div class="row account_management_footer">
                  <div class="footer-links">
                     <a href="privacy-policy.php" target="_blank">Privacy Policy</a>
                     <a href="terms-and-conditions.php" target="_blank">Terms &amp; Conditions</a>
                     <a href="faqs.php" target="_blank">FAQS</a>
                  </div>
               </div>
            </div>
         </div>
      </div>
<!-- Optional: Add some basic styling -->
<!--State Modal HTML -->
<div id="editStatesModal" class="modal" style="display: none;">
        <div class="modal-content">
            <h2>Edit States</h2>
            <form id="editStatesForm">
                <label for="statesSelect">Select States:</label>
                <select id="statesSelect" name="states" multiple="multiple" style="width: 100%;">
                    <!-- Options will be populated dynamically by JavaScript -->
                </select>
                <div class="modal-actions">
                    <button type="button" id="cancelStatesBtn">Cancel</button>
                    <button type="button" id="saveStatesBtn">Save</button>
                </div>
            </form>
        </div>
    </div>
       <?php
include('footer.php');
?>
<style>
    table {
        margin-top: 20px;
        border: 1px solid #ccc;
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        padding: 8px;
        text-align: left;
        border: 1px solid #ddd;
    }
    th {
        background-color: #f2f2f2;
    }
    .btn {
        margin-top: 10px;
        padding: 10px 15px;
        border: none;
        color: white;
        cursor: pointer;
    }
    .btn-primary {
        background-color: #007bff; /* Bootstrap primary color */
    }
    .btn-success {
        background-color: #28a745; /* Bootstrap success color */
    }
    .btn:hover {
        opacity: 0.8;
    }
</style>
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('click', function(event) {
    const countEl = event.target.closest('.assigned-count');
    const container = event.target.closest('.tooltip-container');
    // Click on a count
    if (countEl && container) {
        const tooltip = container.querySelector('.patient-tooltip');
        const visible = tooltip.style.display === 'block';
        // Hide all others
        document.querySelectorAll('.patient-tooltip').forEach(el => el.style.display = 'none');
        // Toggle current
        tooltip.style.display = visible ? 'none' : 'block';
    } else {
        // Clicked outside — hide all
        if (!event.target.closest('.patient-tooltip')) {
            document.querySelectorAll('.patient-tooltip').forEach(el => el.style.display = 'none');
        }
    }
});
</script>
<script>
$(document).ready(function() {
    $('.navbar-toggle').click(function(){
      $('.navbar-collapse').toggleClass('collapse');
    })
    $('#state').select2({
            placeholder: "-- Select State --",
            allowClear: true,
            width: '100%'
        });
    // Fetch data based on state selection
    $('#fetchData').click(function() {
        const selectedState = $('#state').val();
        $('#message').hide(); // Hide previous messages
        if (selectedState) {
            $.ajax({
                url: 'ajax.php',
                type: 'POST',
                data: {
                    action: 22,
                    state: selectedState
                },
                success: function(response) {
                    $('#result').html(response);
                         if ($.fn.DataTable.isDataTable('#patientsTable')) {
                    $('#patientsTable').DataTable().destroy();
                }
                   // Reinitialize DataTables
                if ($.fn.DataTable.isDataTable('#doctorTable')) {
                    $('#doctorTable').DataTable().destroy();
                }
                setTimeout(function() {
                    $('#patientsTable').DataTable();
                    $('#doctorTable').DataTable();
                }, 100);
                // Attach this once globally:
                    $(document).on('click', '.show-patient-list', function () {
                        const html = $(this).data('names');
                        Swal.fire({
                            title: 'Assigned Patients',
                            html: `<div style="max-height: 200px; overflow-y: auto; text-align: left;">${html}</div>`,
                            icon: 'info',
                            confirmButtonText: 'OK'
                        });
                    });
                    
                    // Show input and save/cancel buttons when Edit is clicked
                        $(document).on('click', '.edit-email', function () {
                            const $td = $(this).closest('td');
                            $td.find('.email-text').hide();
                            $td.find('.edit-email').hide();
                            $td.find('.email-input, .save-email, .cancel-email').show();
                        });
                        // Cancel editing
                        $(document).on('click', '.cancel-email', function () {
                            const $td = $(this).closest('td');
                            const original = $td.find('.email-text').text().trim();
                            $td.find('.email-input').val(original);
                            $td.find('.email-text, .edit-email').show();
                            $td.find('.email-input, .save-email, .cancel-email').hide();
                        });
                        // Save editing
                        $(document).on('click', '.save-email', function () {
                            const $td = $(this).closest('td');
                            const newValue = $td.find('.email-input').val().trim();
                            const rowId = $td.closest('tr').data('id');
                             // Debug log
                        console.log('Saving email:', newValue, 'for doctor ID:', rowId);
                            $.post('update_doctor_field.php', {
                                id: rowId,
                                field: 'email',
                                value: newValue
                            }, function (response) {
                                $td.find('.email-text').text(newValue).show();
                                $td.find('.edit-email').show();
                                $td.find('.email-input, .save-email, .cancel-email').hide();
                            }).fail(function () {
                                alert('Failed to save email.');
                            });
                        });
                        // Edit name
                        $(document).on('click', '.edit-name', function () {
                            const $td = $(this).closest('td');
                            $td.find('.name-text').hide();
                            $td.find('.edit-name').hide();
                            $td.find('.name-input, .save-name, .cancel-name').show();
                        });
                        // Cancel name edit
                        $(document).on('click', '.cancel-name', function () {
                            const $td = $(this).closest('td');
                            const original = $td.find('.name-text').text().trim();
                            $td.find('.name-input').val(original);
                            $td.find('.name-text, .edit-name').show();
                            $td.find('.name-input, .save-name, .cancel-name').hide();
                        });
                        // Save name edit
                        $(document).on('click', '.save-name', function () {
                            const $td = $(this).closest('td');
                            const newName = $td.find('.name-input').val().trim();
                            const rowId = $td.closest('tr').data('id');
                            $.post('update_doctor_field.php', {
                                id: rowId,
                                field: 'name',
                                value: newName
                            }, function (response) {
                                $td.find('.name-text').text(newName).show();
                                $td.find('.edit-name').show();
                                $td.find('.name-input, .save-name, .cancel-name').hide();
                            }).fail(function () {
                                alert('Failed to save name.');
                            });
                        });
                        //For State editing
                   const usStates = {
                    "AL": "Alabama", "AK": "Alaska", "AZ": "Arizona", "AR": "Arkansas",
                    "CA": "California", "CO": "Colorado", "CT": "Connecticut", "DE": "Delaware",
                    "FL": "Florida", "GA": "Georgia", "HI": "Hawaii", "ID": "Idaho",
                    "IL": "Illinois", "IN": "Indiana", "IA": "Iowa", "KS": "Kansas",
                    "KY": "Kentucky", "LA": "Louisiana", "ME": "Maine", "MD": "Maryland",
                    "MA": "Massachusetts", "MI": "Michigan", "MN": "Minnesota", "MS": "Mississippi",
                    "MO": "Missouri", "MT": "Montana", "NE": "Nebraska", "NV": "Nevada",
                    "NH": "New Hampshire", "NJ": "New Jersey", "NM": "New Mexico", "NY": "New York",
                    "NC": "North Carolina", "ND": "North Dakota", "OH": "Ohio", "OK": "Oklahoma",
                    "OR": "Oregon", "PA": "Pennsylvania", "RI": "Rhode Island", "SC": "South Carolina",
                    "SD": "South Dakota", "TN": "Tennessee", "TX": "Texas", "UT": "Utah",
                    "VT": "Vermont", "VA": "Virginia", "WA": "Washington", "WV": "West Virginia",
                    "WI": "Wisconsin", "WY": "Wyoming"
                };
                let selectedDoctorId = null;
                $(document).on('click', '.edit-states-btn', function () {
                    selectedDoctorId = $(this).data('id');
                    const currentStates = $(this).data('states') // e.g., "FL,TX,NY"
                        .split(',')
                        .map(s => s.trim().toUpperCase()); // Get selected states
                    const $select = $('#statesSelect');
                    $select.empty(); // Clear existing options
                    // Populate the select options with states
                    for (const [abbr, name] of Object.entries(usStates)) {
                        const selected = currentStates.includes(abbr) ? 'selected' : ''; // Mark selected states
                        $select.append(`<option value="${abbr}" ${selected}>${name}</option>`);
                    }
                    // Initialize select2 AFTER setting the selected states
                    $select.select2({
                        width: '100%',
                        placeholder: 'Select assigned states',
                        allowClear: true
                    });
                    // Set the selected values and update select2 (after initialization)
                    $select.val(currentStates).trigger('change'); // This will ensure select2 is updated
                    $('#editStatesModal').show();
                });
                // Close the modal when cancel is clicked
                $('#cancelStatesBtn').on('click', function () {
                    $('#editStatesModal').hide();
                });
                // Save the updated states when save is clicked
                $('#saveStatesBtn').on('click', function () {
                    const newStates = $('#statesSelect').val(); // Array like ['NY', 'TX']
                    if (!selectedDoctorId || !newStates) return;
                    $.post('update_doctor_field.php', {
                        id: selectedDoctorId,
                        field: 'states',
                        value: newStates.join(',') // Send as comma-separated string
                    }, function (response) {
                        location.reload(); // Or update the table row manually
                    }).fail(function () {
                        alert('Failed to update states.');
                    });
                    // Hide the modal after saving
                    $('#editStatesModal').hide();
                });
                    $(document).on('click', '.delete-doctor', function () {
                        const $btn = $(this);
                        const doctorId = $btn.data('id');
                        if (!confirm("Are you sure you want to delete this provider? This action cannot be undone.")) {
                            return;
                        }
                        $.post('delete_doctor.php', { id: doctorId }, function (response) {
                            const res = JSON.parse(response);
                            if (res.status === 'success') {
                                $btn.closest('tr').remove(); // Remove the row from the table
                            } else {
                                alert('Failed to delete provider: ' + res.message);
                            }
                        }).fail(function () {
                            alert('Error deleting provider.');
                        });
                    });
                },
                error: function(xhr, status, error) {
                    $('#message').text("An error occurred while fetching data.").css('color', 'red').show();
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            $('#message').text("Please select a state.").css('color', 'red').show();
        }
    });
    // Assign or change doctor functionality
    $(document).on('click', '.assignDoctorBtn', function() {
        const patientId = $(this).data('patient-id');
        //const doctorId = $(this).siblings('.doctorSelect').val(); // Get the selected doctor
        const doctorId = $(this).closest('tr').find('.doctorSelect').val();
        if (doctorId) {
            $.ajax({
                url: 'ajax.php',
                type: 'POST',
                data: {
                    action: 23,
                    patient_id: patientId,
                    doctor_id: doctorId
                },
                success: function(response) {
                    const jsonResponse = JSON.parse(response);
                    $('#message').show(); // Show the message area
                    $('#message').text(jsonResponse.message).css('color', jsonResponse.status === 'success' ? 'green' : 'red'); // Show success or error message
                    $('#fetchData').click(); // Refresh the data to show updates
                },
                error: function(xhr, status, error) {
                    $('#message').text("An error occurred while assigning the doctor.").css('color', 'red').show();
                    console.error("AJAX Error:", status, error);
                }
            });
        } else {
            $('#message').text("Please select a doctor.").css('color', 'red').show();
        }
    });
});
</script>
</body>
</html>