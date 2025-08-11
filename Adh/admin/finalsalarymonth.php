<?php
ob_start();
 include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <section class="content-header">
      <h1>Calcul du salaire final</h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">salaire final</li>
      </ol>
    </section>

    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Erreur !</h4>
              ".$_SESSION['error']."
            </div>
          ";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Succès !</h4>
              ".$_SESSION['success']."
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>

      

      

      <!-- "Enregistrer tout les employés" Button -->
      <div class="row">
        <div class="col-md-6">
          <button id="showMonthSelection" class="btn btn-success btn-sm btn-flat">
            Enregistrer tout les employés
          </button>
        </div>
      </div>

      <!-- Month Selection for All Employees (Initially Hidden) -->
      <div id="monthSelectionSection" class="row" style="display: none; margin-top: 20px;">
        <div class="col-md-6">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Sélectionnez le mois</h3>
            </div>
            <div class="box-body">
              <form method="POST" action="finalsalarymonth.php">
                <div class="form-group">
                  <label>Sélectionnez le mois</label>
                  <select class="form-control" name="month_all" required>
                    <option value="">Sélectionnez le mois</option>
                    <?php
                      $months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                                 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
                      foreach($months as $month){
                        echo "<option value='".$month."'>".$month."</option>";
                      }
                    ?>
                  </select>
                </div>
                <button type="submit" name="save_all" class="btn btn-success btn-sm btn-flat">Enregistrer</button>
              </form>
            </div>
          </div>
        </div>
      </div>

      <?php
      if(isset($_POST['save_all'])) {
        $month = $_POST['month_all'];
        $date_ofpay_ = date('Y-m-d');

        // Get all employees
        $emp_sql = "SELECT * FROM employees";
        $emp_query = $conn->query($emp_sql);

        while ($emp_row = $emp_query->fetch_assoc()) {
          $employee_id = $emp_row['id'];
          $name_employee = $emp_row['firstname'] . ' ' . $emp_row['lastname'];
          $salary = $emp_row['salary'];

          // Number of Absences
          $absences_sql = "SELECT COUNT(*) AS absences FROM absence WHERE employee_id = '$employee_id'";
          $absences_query = $conn->query($absences_sql);
          $absences_row = $absences_query->fetch_assoc();
          $absences = $absences_row['absences'];

          // Amount of Advance
          $advance_sql = "SELECT SUM(amount) AS total_advance FROM advance WHERE employee_id = '$employee_id'";
          $advance_query = $conn->query($advance_sql);
          $advance_row = $advance_query->fetch_assoc();
          $total_advance = $advance_row['total_advance'];

          // Calculate Final Salary
          $deduction_for_absences = ($absences * $salary) / 30;
          $final_salary = $salary - $total_advance - $deduction_for_absences;

          // Check if the facture already exists
          $check_sql = "SELECT * FROM facture WHERE name_empl = '$name_employee' AND month = '$month'";
          $check_query = $conn->query($check_sql);

          if($check_query->num_rows == 0) {
            // Insert new facture
            $insert_sql = "INSERT INTO facture (name_empl, salaryfacture, num_absence, tot_amount, final_salary, date_ofpay_, month, Ifpayed, id_emplo_facture) 
                           VALUES ('$name_employee', '$salary', '$absences', '$total_advance', '$final_salary', '$date_ofpay_', '$month', 0, '$employee_id')";
            $conn->query($insert_sql);
          }
        }
        $_SESSION['success'] = 'Salaire final enregistré pour tous les employés avec succès';
        header("Location: finalsalarymonth.php");
      }
      ?>

    </section>
  </div>

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
  

  <script>
    document.getElementById("showMonthSelection").addEventListener("click", function() {
      document.getElementById("monthSelectionSection").style.display = "block";
    });
  </script>

</div>
</body>
</html>
<?php ob_end_flush();?>