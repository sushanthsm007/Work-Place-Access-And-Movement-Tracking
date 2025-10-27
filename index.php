<?php require_once('./config.php') ?>
<!DOCTYPE html>
<html lang="en" class="" style="height: auto;">
  <?php require_once('inc/header.php') ?>
  <body class="hold-transition login-page dark-mode">
    <style>
      body {
        background-image: url("<?php echo validate_image($_settings->info('cover')) ?>");
        background-size: cover;
        background-repeat: no-repeat;
        color: #f1f1f1;
      }

      .login-title {
        text-shadow: 2px 2px #000;
        backdrop-filter: invert(0.3);
        color: #ffffff;
        font-size: 2.5rem;
      }

      .card {
        background-color: rgba(0, 0, 0, 0.85);
        border: none;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.6);
        padding: 20px;
        color: #fff;
        max-width: 450px;
        margin: 0 auto;
      }

      .nav-tabs .nav-link {
        color: #aaa;
        background-color: #1f1f1f;
        border: none;
        transition: all 0.3s ease-in-out;
      }

      .nav-tabs .nav-link.active {
        color: #fff;
        background-color: #111;
        border-bottom: 2px solid #00bcd4;
      }

      .nav-tabs .nav-link:hover {
        background-color: #2c2c2c;
        color: #fff;
      }

      .form-control {
        background-color: #333;
        color: #f1f1f1;
        border: 1px solid #444;
        border-radius: 8px;
        font-size: 1.1rem;
        padding: 10px;
        transition: all 0.3s ease-in-out;
      }

      .form-control:focus {
        background-color: #444;
        border-color: #00bcd4;
        box-shadow: 0 0 5px #00bcd4;
      }

      .btn-primary {
        background-color: #00bcd4; /* Blue Color */
        border: none;
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 1.2rem;
        transition: background-color 0.3s ease-in-out;
      }

      .btn-danger {
        background-color: #e53935;
        border: none;
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 1.2rem;
        transition: background-color 0.3s ease-in-out;
      }

      .btn-primary:hover {
        background-color: #0097a7;
      }

      .btn-danger:hover {
        background-color: #d32f2f;
      }

      .form-group {
        margin-bottom: 15px;
      }

      .btn:focus {
        outline: none;
        box-shadow: 0 0 5px rgba(0,188,212,0.6);
      }

      /* Centering buttons horizontally */
      .form-group .btn {
        width: 45%;
        margin: 0 5px;
      }

      /* Add padding and equal height for the "In" and "Out" buttons */
      .btn-group {
        display: flex;
        justify-content: space-between;
      }

      /* Visitor box as square */
      #custom-tabs-one-visitors {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
        padding: 30px;
        border-radius: 10px;
        background-color: rgba(0, 0, 0, 0.85);
      }

      .form-group {
        margin-bottom: 20px;
      }

      /* Responsive design for mobile devices */
      @media (max-width: 576px) {
        .col-md-8 {
          max-width: 100%;
        }

        .btn-group .btn {
          width: 48%;
        }
      }
    </style>

    <h1 class="text-center py-2 px-2 rounded my-5 login-title"><b><?php echo $_settings->info('name') ?></b></h1>

    <div class="w-100">
      <div class="row justify-content-center">
        <div class="col-12 col-sm-6">
          <div class="card card-primary card-tabs">
            <div class="card-header p-0 pt-1">
              <ul class="nav nav-tabs" id="panel-tab" role="tablist">
                <li class="nav-item">
                  <a class="nav-link active" id="custom-tabs-one-employees-tab" data-toggle="pill" href="#custom-tabs-one-employees" role="tab" aria-controls="custom-tabs-one-employees" aria-selected="true">Employees</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" id="custom-tabs-one-visitors-tab" data-toggle="pill" href="#custom-tabs-one-visitors" role="tab" aria-controls="custom-tabs-one-visitors" aria-selected="false">Visitors</a>
                </li>
              </ul>
            </div>
            <div class="card-body">
              <div class="tab-content" id="panel-tab-Content">
                <div class="tab-pane fade active show" id="custom-tabs-one-employees" role="tabpanel" aria-labelledby="custom-tabs-one-employees-tab">
                  <div class="container-fluid py-5">
                    <form action="" id="employee-log-form">
                      <input type="hidden" name="type">
                      <div class="col-12">
                        <div class="row justify-content-center">
                          <div class="col-md-8">
                            <div class="form-group text-center">
                              <label for="employee_code">Please Enter your employee code.</label>
                              <input type="text" id="employee_code" name="employee_code" class="form-control form-control-lg rounded-0" autofocus autocomplete="off" placeholder="Employee Code">
                            </div>
                            <div class="form-group text-center">
                              <div class="btn-group">
                                <button class="btn btn-lg rounded-pill btn-primary elog" type="button" data-type='1'>In</button>
                                <button class="btn btn-lg rounded-pill btn-danger elog" type="button" data-type='2'>Out</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="tab-pane fade" id="custom-tabs-one-visitors" role="tabpanel" aria-labelledby="custom-tabs-one-visitors-tab">
                  <div class="container-fluid py-5">
                    <form action="" id="visitor-log-form">
                      <input type="hidden" name="type">
                      <div class="col-12">
                        <div class="row justify-content-center">
                          <div class="col-md-8">
                            <div class="form-group text-center">
                              <input type="text" id="name" name="name" class="form-control form-control-lg rounded-0" autocomplete="off" placeholder="Visitor Name">
                            </div>
                            <div class="form-group text-center">
                              <input type="tel" id="contact" name="contact" class="form-control form-control-lg rounded-0" autocomplete="off" placeholder="Contact #" maxlength="10">
                            </div>
                            <div class="form-group text-center">
                              <textarea rows="2" id="address" name="address" class="form-control form-control-lg rounded-0" autocomplete="off" placeholder="Address"></textarea>
                            </div>
                            <div class="form-group text-center">
                              <textarea rows="2" id="purpose" name="purpose" class="form-control form-control-lg rounded-0" autocomplete="off" placeholder="Purpose of Visit"></textarea>
                            </div>
                            <div class="form-group text-center">
                              <div class="btn-group">
                                <button class="btn btn-lg rounded-pill btn-primary elog" type="button" data-type='1'>In</button>
                                <button class="btn btn-lg rounded-pill btn-danger elog" type="button" data-type='2'>Out</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.card -->
          </div>
        </div>
      </div>
    </div>

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>

    <script>
      function alert_swal($title = "", $message = "", $type = "success", $timer = 3500) {
        Swal.fire({
          icon: $type,
          title: $title,
          text: $message,
          timer: $timer
        }).then((result) => {
          setTimeout(() => {
            if (result.isConfirmed === true || result.isDismissed === true) {
              if ($('form#employee-log-form #employee_code').is(":visible") === true)
                $('form#employee-log-form #employee_code').show().trigger('focus');
              if ($('form#visitor-log-form #name').is(":visible") === true)
                $('form#visitor-log-form #name').show().trigger('focus');
            }
          }, 650);
        })
      }

      function validateForm(formType) {
        let valid = true;

        if (formType === 'employee') {
          const employeeCode = $('#employee_code').val().trim();
          if (!employeeCode) {
            alert_swal('Validation Error', 'Please enter your employee code.', 'error');
            valid = false;
          }
        }

        if (formType === 'visitor') {
          const name = $('#name').val().trim();
          const contact = $('#contact').val().trim();
          const address = $('#address').val().trim();
          const purpose = $('#purpose').val().trim();

          if (!name) {
            alert_swal('Validation Error', 'Please enter your name.', 'error');
            valid = false;
          } else if (!/^\d{10}$/.test(contact)) { // Validate contact for exactly 10 digits
            alert_swal('Validation Error', 'Contact number must be exactly 10 digits.', 'error');
            valid = false;
          } else if (!address) {
            alert_swal('Validation Error', 'Please enter your address.', 'error');
            valid = false;
          } else if (!purpose) {
            alert_swal('Validation Error', 'Please enter the purpose of your visit.', 'error');
            valid = false;
          }
        }

        return valid;
      }

      $('.elog').click(function () {
        const formType = $(this).closest('form').attr('id') === 'employee-log-form' ? 'employee' : 'visitor';
        if (validateForm(formType)) {
          const form = formType === 'employee' ? $('#employee-log-form') : $('#visitor-log-form');
          form.find('input[name="type"]').val($(this).data('type'));
          form.submit();
        }
      });
    </script>
  </body>
</html>
