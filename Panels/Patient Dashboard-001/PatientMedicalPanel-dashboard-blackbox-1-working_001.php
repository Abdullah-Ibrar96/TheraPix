<?php
include '../../assets/config.php';
?>
<?php
session_start();
// $_SESSION['user_id'];
// $_SESSION['user_name'];
// $_SESSION['user_role'];
// $_SESSION['role'] = $user['role'];
// $patientEmail = $_SESSION['user_email'];
$anotherPageQueryString = $_GET['email'];
    $patient_profile = mysqli_query($conn, "SELECT * FROM patient_profile_management WHERE email = '$anotherPageQueryString'");
    // $patient_profile1 = [];
    while ($row1 = mysqli_fetch_assoc($patient_profile)) {
    $patient_profile1[] = $row1; // Store each row in array
    }
?>
<?php
    $result = mysqli_query($conn, "SELECT * FROM prescription_management WHERE email = '$anotherPageQueryString' ORDER BY created_at DESC");
    // $result = mysqli_query($conn, "SELECT * FROM prescription_management");
    while ($row = mysqli_fetch_assoc($result)) {
    $prescriptions[] = $row; // Store each row in array
    }
?>
<?php
    $result = mysqli_query($conn, "SELECT * FROM medicine_prescription ORDER BY created_at DESC");
    // $result = mysqli_query($conn, "SELECT * FROM prescription_management");
    while ($row2 = mysqli_fetch_assoc($result)) {
    $prescriptions2[] = $row2; // Store each row in array
    }
?>
    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Medical Panel</title>
    <!-- Bootstrap CSS for modern, responsive UI -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="PatientMedicalPanel-dashboard-blackbox-1-working_001.css" rel="stylesheet">
    <!-- Custom CSS for additional styling -->

</head>
<body>
    <!-- Dashboard Header -->
     <?php foreach ($patient_profile1 as $row1): ?>
    <header class="dashboard-header text-center">
        <div class="container">
            <h1 class="mb-0">Patient Medical Panel</h1>
            <p class="mb-0">Welcome, <strong><?= $row1 ['first_name'] ?></strong>. Manage your medical history here.</p>
            <p class="mb-0">Patient ID: <strong><?= $row1 ['users_id'] ?></strong> | Blood: <strong><?= $row1 ['first_name'] ?></strong> | Age: <strong><?= $row1 ['age'] ?></strong></p>
        </div>
    </header>
    <?php endforeach; ?>

    <div class="container-fluid mt-4">
        <!-- Navigation Tabs -->
        <ul class="nav nav-tabs justify-content-center mb-4" id="dashboardTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="diagnoses-tab" data-bs-toggle="tab" data-bs-target="#diagnoses" type="button" role="tab">Diagnosis History</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="vitals-tab" data-bs-toggle="tab" data-bs-target="#vitals" type="button" role="tab">Medical Vitals</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="prescriptions-tab" data-bs-toggle="tab" data-bs-target="#prescriptions" type="button" role="tab">Prescriptions</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="report-tab" data-bs-toggle="tab" data-bs-target="#report" type="button" role="tab">All Reports</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab">Upload Reports</button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="dashboardTabContent">
            <!-- Diagnosis History Tab -->
            <div class="tab-pane fade show active" id="diagnoses" role="tabpanel">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Past Diagnoses</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <!-- Sample Data - Replace with dynamic data -->
                                    <?php foreach ($prescriptions as $row): ?>
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                            <h6 class="mb-1"><?= $row['Diagnosis_title'] ?></h6>
                                            <small class="text-muted"><strong>Diagnosis: </strong><?= $row['Diagnostics'] ?> | <strong>By: </strong>DR.<?= $row['diagnosis_By'] ?></small>
                                            <p class="text-muted"><strong>Date:</strong><?= $row['created_at'] ?></p>
                                        </div>
                                        <span class="badge bg-secondary"><?= $row['created_at'] ?></span>
                                    </div>
                                        <?php endforeach; ?>
                                </div>
                                <!-- Add more items as needed -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Medical Vitals Tab -->
            <div class="tab-pane fade" id="vitals" role="tabpanel">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Vital Records</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <?php foreach ($prescriptions as $row): ?>
                                    <!-- Sample Data - Vitals as Cards -->
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Blood Pressure</h5>
                                                <p class="card-text fs-1 text-primary"><?= $row['bp'] ?> mmHg</p>
                                                <small class="text-muted">Date: <?= $row['created_at'] ?></small>
                                                
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Temperature</h5>
                                                <p class="card-text fs-1 text-warning"><?= $row['temp'] ?>°F</p>
                                                <!-- <p class="card-text fs-1 text-warning"><?= $row['temp'] ?>°F</p> -->
                                                <small class="text-muted">Date: <?= $row['created_at'] ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Heart Rate</h5>
                                                <p class="card-text fs-1 text-danger"><?= $row['hr'] ?> bpm</p>
                                                <small class="text-muted">Date: <?= $row['created_at'] ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                    <!-- Add more vital cards for historical data -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Prescriptions Tab -->
            <div class="tab-pane fade" id="prescriptions" role="tabpanel">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Prescription History</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($prescriptions as $row): ?>
                                    <!-- Sample Prescription 1 -->
                                    <div class="border-bottom pb-3 mb-3">
                                        <h6 class="mb-1">Report Uploaded Date: <?= $row2['created_at'] ?></h6>
                                        <h6 class="mb-1">Report: <?= $row2['report_title'] ?></h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <img src="<?= $row2['dr_prescription_image'] ?>" alt="Prescription Preview" class="img-fluid prescription-preview">
                                            </div>
                                            <?php endforeach; ?>
                                            <?php foreach ($prescriptions2 as $row2): ?>
                                        <div class="col-md-9">
                                            <ul class="list-unstyled">
                                                <li><strong><?= $row2['medName'] ?></strong> - <?= $row2['dosage'] ?>, <?= $row2['frequency'] ?>, Till <?= $row2['duration'] ?></li>
                                                <!-- <li><strong>Lisinopril</strong> - 10mg, 1 tablet daily</li> -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- all report -->
            <div class="tab-pane fade" id="report" role="tabpanel">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">All Uploaded Reports</h5>
                            </div>
                            <div class="card-body">
                                <?php foreach ($prescriptions2 as $row2): ?>
                                <!-- Sample Prescription 1 -->
                                <div class="border-bottom pb-3 mb-3">
                                    <h6 class="mb-1">Uploaded Date Date: <?= $row2['created_at'] ?></h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <img src="<?= $row2['patient_medical_report'] ?>" alt="Prescription Preview" class="img-fluid prescription-preview">
                                        </div>
                                        <div class="col-md-9">
                                            <ul class="list-unstyled">
                                                <li><strong><?= $row2['report_title'] ?></strong></li>
                                                <!-- <li><strong>Lisinopril</strong> - 10mg, 1 tablet daily</li> -->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                 <?php endforeach; ?>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Report Upload Panel Tab -->
            <div class="tab-pane fade" id="upload" role="tabpanel">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">Upload Your Medical Reports</h5>
                            </div>
                            <div class="card-body">
                                <div class="upload-area" id="uploadArea">
                                    <p class="mb-2">Drag and drop files here or click to select</p>
                                    <!-- <form action="" method="POST">    
                                        <input type="file" id="fileInput" accept="image/*,.pdf,.doc,.docx" multiple class="d-none">
                                        <button class="btn btn-primary" onclick="document.getElementById('fileInput').click()">Select Files</button>
                                    </form> -->
                                    <form action="patient_report_Backend.php?tab=reports" method="POST" enctype="multipart/form-data" class="upload-form-css">
                                        <input type="text" name="title" placeholder="Image title" required>
                                        <input type="file" name="report_files" required class="input-file-report">
                                        <button type="submit" class="btn btn-success mt-3">Upload</button>
                                    </form>

                                    <p class="text-muted small mt-2">Supported: PDFs, Images (JPG, PNG), Documents</p>
                                </div>
                                <!-- <div id="filePreview" class="mt-3"></div> -->
                                <button id="uploadBtn" class="btn btn-success mt-3 d-none" onclick="uploadFiles()">Upload Reports</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
     <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> -->

    <!-- Custom JS for Interactivity -->
    <script src="JavaScriptCode.js"></script>
</body>
</html>
