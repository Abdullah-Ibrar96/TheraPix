<?php
// session_start();
include("./backend_Php/config.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Profile Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assests/Patient_Profile_Management.css">
    <style>
        
    </style>
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-hospital-user"></i>
                <h1>Patient Profile Management</h1>
            </div>
        </header>

        <div class="tabs">
            <div class="tab active" data-tab="personal">Personal Information</div>
            <div class="tab" data-tab="medical">Medical ID</div>
        </div>

        <!-- Personal Information Section -->
        <div class="card tab-content" id="personal">
            <?php
            $queryStringPatientProfile = $_GET['email'];
            // if (isset($_SESSION['email'])) {
            //  $email = $_SESSION['email'];
            //  $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

             $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$queryStringPatientProfile'");
             // $row = mysqli_fetch_array($query);
             // echo "This is Echo Testing" . $row;
             while ($row = mysqli_fetch_array($query)) {
            echo "
            <form action='./backend_Php/P_P_M_Process.php' method='POST'>
            <div class='card-header'>
                <h2 class='card-title'>
                    <i class='fas fa-user'></i> Personal Information
                </h2>
            </div>

            <div class='form-row'>
            <input type='hidden' id='firstName' name='users_id' value={$row['id']}>
                <div class='form-field'>
                    <label for='firstName'>First Name</label>
                    <input type='text' id='firstName' name='firstName' value='{$row['name']}' readonly>
                </div>
                <div class='form-field'>
                    <label for='lastName'>Last Name</label>
                    <input type='text' id='lastName' name='firstName'>
                </div>
            </div>

            <div class='form-row'>
                <div class='form-field'>
                    <label for='dob'>Date of Birth</label>
                    <input type='date' name='dob' id='dob' required >
                </div>
                <div class='form-field'>
                    <label for='lastName'>Age</label>
                    <input type='number' id='age' name='age'>
                </div>
                <div class='form-field'>
                    <label for='gender'>Gender</label>
                    <select id='gender' name='gender' required >
                        <option value='female' selected>Female</option>
                        <option value='male'>Male</option>
                        <option value='other'>Other</option>
                    </select>
                </div>
            </div>

            <div class='form-field'>
                <label for='address'>Address</label>
                <input type='text' id='address' name='address' required >
            </div>

            <div class='form-row'>
                <div class='form-field'>
                    <label for='city'>City</label>
                    <input type='text' id='city' name='city' required >
                </div>
            </div>
            <div class='form-row'>
                <div class='form-field'>
                    <label for='phone'>Phone Number</label>
                    <input type='tel' id='phone' name='mobile_presonal' required >
                </div>
                <div class='form-field'>
                    <label for='email'>Email Address</label>
                    <input type='email' id='email' name='email' value='{$row['email']}' readonly required >
                </div>
            </div>

            <div class='card-header' style='margin-top: 30px;'>
                <h2 class='card-title'>
                    <i class='fas fa-exclamation-circle'></i> Emergency Contact
                </h2>
            </div>

            <div class='form-row'>
                <div class='form-field'>
                    <label for='emergencyName'>Emergency Contact Name</label>
                    <input type='text' id='emergencyName' name='emergencyName' required >
                </div>
                <div class='form-field'>
                    <label for='emergencyRelationship'>Relationship</label>
                    <input type='text' id='emergencyRelationship' name='emergencyRelationship' required >
                </div>
            </div>

            <div class='form-row'>
                <div class='form-field'>
                    <label for='emergencyPhone'>Emergency Contact Phone</label>
                    <input type='tel' id='emergencyPhone' name='emergencyPhone' required >
                </div>
            </div>
            <input type='submit' class='btn-primary submit_patient' name='patient_submit'></input>    
            </form>";
        }
    // }
            ?>
        </div>

        <!-- Medical ID Section -->
        <div class="card tab-content" id="medical" style="display: none;">
            <div class="card-header">
                <h2 class="card-title">
                    <i class="fas fa-id-card"></i> Medical ID Information
                </h2>
            </div>

            <div class="medical-id-card">
                <div class="medical-id-header">
                    <div class="medical-id-title">Medical ID Card</div>
                    <i class="fas fa-hospital fa-2x"></i>
                </div>
                <div class="medical-id-number">MED-8745-2291</div>
                <div>Sarah Johnson</div>
                <div>Date of Birth: 07/23/1985</div>
                <div class="medical-id-footer">
                    <div>Issued: 01/15/2022</div>
                    <div>Valid Thru: 01/15/2025</div>
                </div>
            </div>

            <div class="form-field">
                <label for="primaryCare">Primary Care Physician</label>
                <input type="text" id="primaryCare" value="Dr. Emily Chen">
            </div>

            <div class="form-field">
                <label for="insurance">Insurance Provider</label>
                <input type="text" id="insurance" value="HealthCare Plus">
            </div>

            <div class="form-field">
                <label for="policyNumber">Policy Number</label>
                <input type="text" id="policyNumber" value="HCP-882467">
            </div>

            <div class="form-field">
                <label for="bloodType">Blood Type</label>
                <select id="bloodType">
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+" selected>AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                    <option value="unknown">Unknown</option>
                </select>
            </div>

            <div class="form-field">
                <label for="allergies">Allergies</label>
                <textarea id="allergies" rows="3">Penicillin, Shellfish</textarea>
            </div>

            <div class="form-field">
                <label for="conditions">Medical Conditions</label>
                <textarea id="conditions" rows="3">Asthma, Hypertension</textarea>
            </div>
        </div>

        <!-- Preferences Section -->

    </div>

    <script src="assests/Patient_Profile_Management.js"></script>
</body>
</html>
