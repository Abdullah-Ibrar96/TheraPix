    <div class="container-fluid mt-4">
        <!-- Navigation Tabs -->
        <!-- <ul class="nav nav-tabs justify-content-center mb-4" id="dashboardTabs" role="tablist">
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
                <button class="nav-link" id="upload-tab" data-bs-toggle="tab" data-bs-target="#upload" type="button" role="tab">Upload Reports</button>
            </li>
        </ul> -->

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
                                            <small class="text-muted" style="color: blue;" >Diagnosis: <?= $row['Diagnostics'] ?> | By: <?= $row['Diagnostics'] ?></small>
                                        </div>
                                        <span class="badge bg-secondary"><?= $row['created_at'] ?></span>
                                    </div>
                                    <?php endforeach; ?>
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
                                    <!-- Sample Data - Vitals as Cards -->
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Blood Pressure</h5>
                                                <p class="card-text fs-1 text-primary"><?= $row['Diagnostics'] ?> mmHg</p>
                                                <small class="text-muted"><?= $row['created_at'] ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Temperature</h5>
                                                <p class="card-text fs-1 text-warning"><?= $row['Diagnostics'] ?>°F</p>
                                                <small class="text-muted"><?= $row['created_at'] ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="card vital-card h-100">
                                            <div class="card-body text-center">
                                                <h5 class="card-title">Heart Rate</h5>
                                                <p class="card-text fs-1 text-danger"><?= $row['Diagnostics'] ?> bpm</p>
                                                <small class="text-muted"><?= $row['created_at'] ?></small>
                                            </div>
                                        </div>
                                    </div>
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
                                <!-- Sample Prescription 1 -->
                                <div class="border-bottom pb-3 mb-3">
                                    <h6 class="mb-1">Prescription Date: 2023-10-15</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <img src="https://via.placeholder.com/200x250?text=Prescription+Image" alt="Prescription Preview" class="img-fluid prescription-preview">
                                        </div>
                                        <div class="col-md-9">
                                            <ul class="list-unstyled">
                                                <li><strong>Aspirin</strong> - 100mg, 1 tablet daily</li>
                                                <li><strong>Lisinopril</strong> - 10mg, 1 tablet daily</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- Sample Prescription 2 -->
                                <div class="border-bottom pb-3 mb-3">
                                    <h6 class="mb-1">Prescription Date: 2023-09-20</h6>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <img src="https://via.placeholder.com/200x250?text=Prescription+Image+2" alt="Prescription Preview" class="img-fluid prescription-preview">
                                        </div>
                                        <div class="col-md-9">
                                            <ul class="list-unstyled">
                                                <li><strong>Amoxicillin</strong> - 500mg, 1 tablet 3x daily</li>
                                                <li><strong>Ibuprofen</strong> - 200mg, as needed</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!-- Add more prescriptions as needed -->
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
                                    <input type="file" id="fileInput" accept="image/*,.pdf,.doc,.docx" multiple class="d-none">
                                    <button class="btn btn-primary" onclick="document.getElementById('fileInput').click()">Select Files</button>
                                    <p class="text-muted small mt-2">Supported: PDFs, Images (JPG, PNG), Documents</p>
                                </div>
                                <div id="filePreview" class="mt-3"></div>
                                <button id="uploadBtn" class="btn btn-success mt-3 d-none" onclick="uploadFiles()">Upload Reports</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>