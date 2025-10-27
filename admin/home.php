<h1 class="text-dark font-weight-bold mb-4">WELCOME TO EMPLOYEE AND GATE PASS LOGGING SYSTEM</h1>
<hr class="border-dark">

<div class="row">
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="info-box shadow border border-success rounded-lg" style="background: linear-gradient(135deg, #e0f7fa, #b2ebf2);">
            <span class="info-box-icon text-white rounded-circle" style="background-color: #00796b;"><i class="fas fa-building"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold text-dark">Departments</span>
                <span class="info-box-number text-right text-dark">
                    <?php echo $conn->query("SELECT * FROM `department_list` where `status` = 1")->num_rows; ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="info-box shadow border border-warning rounded-lg" style="background: linear-gradient(135deg, #fff3e0, #ffe0b2);">
            <span class="info-box-icon text-white rounded-circle" style="background-color: #f57c00;"><i class="fas fa-list"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold text-dark">Designations</span>
                <span class="info-box-number text-right text-dark">
                    <?php echo $conn->query("SELECT * FROM `designation_list` where `status` = 1")->num_rows; ?>
                </span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="info-box shadow border border-primary rounded-lg" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
            <span class="info-box-icon text-white rounded-circle" style="background-color: #1976d2;"><i class="fas fa-user-friends"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold text-dark">Employees</span>
                <span class="info-box-number text-right text-dark">
                    <?php echo $conn->query("SELECT * FROM `employee_list` where `status` = 1")->num_rows; ?>
                </span>
            </div>
        </div>
    </div>

    <?php if($_settings->userdata('type') == 1): ?>
    <div class="col-12 col-sm-6 col-md-3 mb-4">
        <div class="info-box shadow border border-teal rounded-lg" style="background: linear-gradient(135deg, #e0f2f1, #b2dfdb);">
            <span class="info-box-icon text-white rounded-circle" style="background-color: #004d40;"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text font-weight-bold text-dark">Users</span>
                <span class="info-box-number text-right text-dark">
                    <?php echo $conn->query("SELECT * FROM `users` where id != 1 ")->num_rows; ?>
                </span>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
