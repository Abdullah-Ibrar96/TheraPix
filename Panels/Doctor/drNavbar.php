<?php
session_start();
$userEmail =  $_SESSION['user_email'];

?>
<nav id="sidebar">
        <div class="sidebar-header">
            <h3><?= $drName?></h3>
        </div>

        <ul class="list-unstyled components">
            <li>
                <a href="#">
                    <i class="fas fa-calendar-check"></i>
                    <span>Appointments</span>
                </a>
            </li>
            <!-- <li>
                <a href="doctors.php">
                    <i class="fas fa-user-md"></i>
                    <span>Doctors</span>
                </a>
            </li> -->
            <li>
                <a href="doctor_allpatient.php?email=<?= $userEmail ?>">
                    <i class="fas fa-user-injured"></i>
                    <span>Patients</span>
                </a>
            </li>
            <li>
                <a href="../../assets/logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>