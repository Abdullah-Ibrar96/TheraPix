<?php
session_start();

include './backend_Php/config.php';
?>
<?php
    $patient_profile = mysqli_query($conn, "SELECT * FROM patient_profile_management LIMIT 1");
    while ($row1 = mysqli_fetch_assoc($patient_profile)) {
    $patient_profile1[] = $row1; // Store each row in array
    }
?>
<?php
    $result = mysqli_query($conn, "SELECT * FROM prescription_management ORDER BY created_at DESC LIMIT 1");
    while ($row = mysqli_fetch_assoc($result)) {
    $prescriptions[] = $row; // Store each row in array
    }
?>
<?php
    $queryString =  $_SESSION['email'];
    $result2 = mysqli_query($conn, "SELECT * FROM appointments WHERE email ='$queryString' ORDER BY created_at DESC ");
    while ($row2 = mysqli_fetch_assoc($result2)) {
    $prescriptions2[] = $row2; // Store each row in array
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assest/doctor_patient_panel.css">
    <title>Doctor Panel</title>
</head>
<body>
    <header>
        <h1>Doctor Panel - Patient: John Doe</h1>
        <p>Role: Doctor | Logged in as Dr. Smith</p>
    </header>

    <main>
        <!-- 6) Dashboard Overview -->
        <section class="overview" id="dashboard">
            <h2>Dashboard Overview</h2>
            <div class="cards">
                <div class="card">
                    <h3>Today's Appointments</h3>
                    <p>2 Scheduled</p>
                    <ul>
                        <p>10:00 AM - Follow-up</p>
                        <p>2:00 PM - Consultation</p>
                    </ul>
                </div>
                <!-- <div class="card">
                    <h3>Pending Reports</h3>
                    <p>3 Unreviewed</p>
                    <ul>
                        <p>Lab Results (Blood Test)</p>
                        <p>X-Ray Imaging</p>
                        <p>Previous Prescription</p>
                    </ul>
                </div>
                <div class="card">
                    <h3>Recent Activity</h3>
                    <p>Last Update: 2 days ago</p>
                    <ul>
                        <p>Clinical Note Added</p>
                        <p>Prescription Updated</p>
                    </ul>
                </div> -->
            </div>
        </section>

        <!-- 1) Patient Profile Section -->
        <section class="patient-profile" id="profile">
            <h2>Patient Profile</h2>
            
            <!-- Demographics -->
            <div class="demographics">
                <?php foreach ($patient_profile1 as $row1): ?>
                <div><strong>Name:</strong><?= $row1['first_name'] ?></div>
                <div><strong>Age:</strong><?= $row1['age'] ?></div>
                <div><strong>Gender:</strong><?= $row1['gender'] ?></div>
                <div><strong>Contact:</strong><?= $row1['phone_number'] ?></div>
                <div><strong>E-mail:</strong>
                <p style="font-size: 13px;" ><?= $row1['email'] ?></p></div>
                <?php endforeach; ?>
            </div>

            <!-- Medical History -->
            <div class="medical-history">
                <div>
                    <strong>Diagnosis History:</strong>
                    <ul>
                        <?php foreach ($prescriptions as $row): ?>
                        <li><?= $row['Diagnosis_title'] ?></li>
                        <li><?= $row['Diagnostics'] ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button onclick="openModal('vitalsModal')"><a href="#">For Full Medical History Click Here </a></button>
                </div>
            </div>

            <!-- Uploaded Reports -->
            <div class="uploaded-reports">
                <div class="report-item" onclick="previewReport('lab.pdf')">Lab Results (Blood Test)</div>
                <div class="report-item" onclick="previewReport('xray.jpg')">X-Ray Imaging</div>
                <div class="report-item" onclick="previewReport('prescription.pdf')">Previous Prescription</div>
            </div>
        </section>

        <!-- 5) Report Review Section -->
        <section class="report-review" id="reports">
            <h2>Report Review</h2>
            <div class="reports-list">
                <div class="report-item" onclick="openModal('reviewModal')">
                    Lab Results - Mark as Reviewed
                    <button onclick="markReviewed(event)">Mark Reviewed</button>
                </div>
                <div class="report-item" onclick="openModal('reviewModal')">
                    X-Ray Imaging - Mark as Reviewed
                    <button onclick="markReviewed(event)">Mark Reviewed</button>
                </div>
                <div class="report-item" onclick="openModal('reviewModal')">
                    Previous Prescription - Mark as Reviewed
                    <button onclick="markReviewed(event)">Mark Reviewed</button>
                </div>
            </div>
        </section>

        <!-- 2) Medical Update Module -->
        <section class="medical-update" id="update">
            <h2>Medical Update</h2>
            <button onclick="openModal('vitalsModal')">Create Vitals</button>
                <?php foreach ($prescriptions as $row): ?>
                <p>Current Vitals: BP: <?= $row['bp'] ?> | Heart Rate: <?=$row['hr'] ?> bpm | Temp: <?= $row['temp'] ?> | Checking Date: <?= $row['created_at'] ?></p>
                <button onclick="openModal('vitalsModal')">Update Vitals</button>
                <?php endforeach; ?>
        </section>

        <!-- 3) Diagnosis Module -->
        <section class="diagnosis" id="diagnosis">
            <h2>Diagnosis</h2>
            <form id="diagnosisForm" enctype="multipart/form-data">
                <input type="text" id="diagnosisInput" name="diagnosisInput" placeholder="Enter Diagnosis" required />
                <input type="file" id="testAttachment" name="image" accept=".pdf,.jpg,.png" required />
                <input type="text" id="diagnosticNotes" name="diagnosticnotes" placeholder="Diagnostic Notes" required />
                <button type="submit">Save Diagnostic Report</button>
            </form>
        </section>

        <!-- 4) Prescription Management -->
         <section class="prescription" id="prescription">
            <h2>Prescription Management</h2>
            <button onclick="openModal('prescriptionModal')">Create New Prescription</button>
            <div id="edit-Discontinue" class="">
                <strong>Prescriptions:</strong>
                <ul>
                    <?php foreach ($prescriptions as $row): ?>
                    <li><?= $row['medName']?></li>
                    <li><?=$row['dosage']?></li>
                    <li><?=$row['frequency']?></li>
                    <li><?=$row['duration']?></li>
                    <button onclick="openModal('editModal')">Edit</button>
                    <button onclick="discontinuePrescription()">Discontinue</button>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    </main>

    <!-- Modals -->
    <!-- Update Modal -->
    <!-- <div id="updateModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('updateModal')">&times;</span>
            <h3>Add Clinical Notes</h3>
            <form id="updateForm">
                <textarea id="clinicalNotes" placeholder="Enter notes..." rows="5" required></textarea>
                <input type="text" id="progress" placeholder="Treatment Progress" required>
                <button type="submit">Save Update</button>
            </form>
        </div>
    </div> -->

    <!-- Vitals Modal -->
    <div id="vitalsModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('vitalsModal')">&times;</span>
            <h3>Update Vitals</h3>
            <form id="vitalsForm">
                <!-- <div class="form-row"> -->
                    <input type="text" id="bp" placeholder="Blood Pressure (e.g., 120/80)" required>
                    <input type="text" id="hr" placeholder="Heart Rate" required>
                <!-- </div> -->
                <input type="text" id="temp" placeholder="Temperature" required>
                <button type="submit">Save Vitals</button>
            </form>
        </div>
    </div>

    <!-- Prescription Modal -->
    <div id="prescriptionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('prescriptionModal')">&times;</span>
            <h3>Create Prescription</h3>
            <!-- <form id="prescriptionForm" onsubmit="createTask(e)"> -->

            <form id="prescriptionForm">
                <input type="text" id="medName" name="medName" placeholder="Medicatioasdn Name" required>
                <input type="text" id="dosage" name="dosage" placeholder="Dosage (e.g., 500mg)" required>
                <input type="text" id="frequency" name="frequency" placeholder="Frequency (e.g., Daily)" required>
                <input type="text" id="duration" name="duration" placeholder="Duration (e.g., 30 days)" required>
                <!-- <label><input type="checkbox" id="digitalSend"> Send Digitally</label> -->
                <button type="submit">Save Prescription</button>
                 <!-- <button type="submit" onclick="createTask()">Save Prescription</button> -->
            </form>
        </div>
    </div>

    <!-- Edit Modal (Simple placeholder) -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <form id="prescriptionForm">
                <!-- <input type='hidden' name='id' value='{$row['id']}'> -->
                <input type="hidden" datad-id="" placeholder="Medicatioasdn Name" required>
                <input type="text" datad-medName="" id="medName" name="medName" placeholder="Medicatioasdn Name" required>
                <input type="text" dataddosage id="dosage" name="dosage" placeholder="Dosage (e.g., 500mg)" required>
                <input type="text" datad-frequency id="frequency" name="frequency" placeholder="Frequency (e.g., Daily)" required>
                <input type="text" datad-duration id="duration" name="duration" placeholder="Duration (e.g., 30 days)" required>
                <button type="submit" onclick="alert('Edited! (Mock)')">Save Prescription</button>
                 <!-- <button type="submit" onclick="createTask()">Save Prescription</button> -->
            </form>
            <!-- <button onclick="alert('Edited! (Mock)')">Save Edits</button> -->
        </div>
    </div>

    <!-- Review Modal -->
    <div id="reviewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('reviewModal')">&times;</span>
            <h3>Review Report</h3>
            <div id="modalPreview" class="report-preview">
                <p>Placeholder Preview: This would show PDF/Image content here.</p>
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPk1vY2sgUmVwb3J0PC90ZXh0Pjwvc3ZnPg==" alt="Mock Report" style="max-width:100%;">
            </div>
            <button onclick="markReviewedFromModal()">Mark as Reviewed</button>
        </div>
    </div>

    <!-- Report Preview Modal (for Uploaded Reports) -->
    <div id="previewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('previewModal')">&times;</span>
            <h3>Report Preview</h3>
            <div id="previewContent" class="report-preview">
                <p>Placeholder: Preview of selected report (PDF/Image).</p>
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzk5OSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlJlcG9ydCBQcmV2aWV3PC90ZXh0Pjwvc3ZnPg==" alt="Mock Preview" style="max-width:100%;">
            </div>
        </div>
    </div>
    <script src="assest/doctor_patient_panel.js"></script>
    </body>
</html>