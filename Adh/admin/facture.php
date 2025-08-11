<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<?php
// Fetch total final salary from SQL
$total_salary_query = $conn->query("SELECT SUM(final_salary) AS total_final_salary FROM facture");
$total_salary_row = $total_salary_query->fetch_assoc();
$total_final_salary = $total_salary_row['total_final_salary'];
$total_tot_amount_query = $conn->query("SELECT SUM(tot_amount) AS total_tot_amount FROM facture");
$total_tot_amount_row = $total_tot_amount_query->fetch_assoc();
$total_tot_amount = $total_tot_amount_row['total_tot_amount'];
?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <div class="content-wrapper">
    <section class="content-header">
      <h1>
      Bulletins de paie
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Factures</li>
      </ol>
    </section>
    <section class="content">

<button id="showCalcSection" class="btn btn-primary">Calculer le Total</button>

<div id="calcSection" style="display: none; margin-top: 20px;">
  <h4>Choisissez un mois :</h4>
  <select class="form-control" id="calcMonth">
    <option value="">Sélectionner un mois</option>
    <?php
    $months = ["Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
               "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"];
    foreach ($months as $month) {
      echo "<option value='$month'>$month</option>";
    }
    ?>
  </select>
  <button id="calculateTotal" class="btn btn-success" style="margin-top: 10px;">Calculer</button>
  <h3 id="resultTotal" style="margin-top: 20px;"></h3>
</div>

    <section class="content">
      <?php
        if (isset($_SESSION['error'])) {
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              " . $_SESSION['error'] . "
            </div>
          ";
          unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              " . $_SESSION['success'] . "
            </div>
          ";
          unset($_SESSION['success']);
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['idfacture']) && isset($_POST['action']) && $_POST['action'] == 'pay') {
          $idfacture = $_POST['idfacture'];

          $query = $conn->query("SELECT id_emplo_facture FROM facture WHERE idfacture = '$idfacture'");
          $row = $query->fetch_assoc();
          $employee_id = $row['id_emplo_facture'];

          $update_facture_sql = "UPDATE facture SET Ifpayed = 1 WHERE idfacture = '$idfacture'";
          $delete_absences_sql = "DELETE FROM absence WHERE employee_id = '$employee_id'";
          $delete_advance_sql = "DELETE FROM advance WHERE employee_id = '$employee_id'";

          if ($conn->query($update_facture_sql) && $conn->query($delete_absences_sql) && $conn->query($delete_advance_sql)) {
            $_SESSION['success'] = 'Invoice marked as paid. Absences and advance data reset.';
          } else {
            $_SESSION['error'] = 'Error while processing the payment.';
          }
          exit;
        }
      ?>

      <form method="GET" action="facture.php">
        <div class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label for="month">Filtrer par mois:</label>
              <select class="form-control" name="month" id="month">
                <option value="">Selectionner Mois</option>
                <?php
                $months = [
    
  
                  "Janvier", "Février", "Mars", "Avril", "Mai", "Juin",
                      
                      
                  "Juillet", "Août", "Septembre", "Octobre", "Novembre", "Décembre"
                  ];
                foreach ($months as $month) {
                  echo "<option value='$month'" . (isset($_GET['month']) && $_GET['month'] == $month ? 'selected' : '') . ">$month</option>";
                }
                ?>
              </select>
            </div>
          </div>
          
          <div class="col-md-4">
            <div class="form-group">
              <label for="status">Filtrer par Status:</label>
              <select class="form-control" name="status" id="status">
                <option value="">Select Status</option>
                <option value="1" <?= isset($_GET['status']) && $_GET['status'] == '1' ? 'selected' : '' ?>>Payé</option>
                <option value="0" <?= isset($_GET['status']) && $_GET['status'] == '0' ? 'selected' : '' ?>>Non Payé</option>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label for="name">Rechercher par nom:</label>
              <input type="text" class="form-control" name="name" id="name" value="<?= isset($_GET['name']) ? $_GET['name'] : '' ?>" placeholder="Search by name">
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>&nbsp;</label>
              <button type="submit" class="btn btn-primary btn-sm btn-flat form-control">Apply Filters</button>
            </div>
          </div>
        </div>
      </form>
      




      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <h3 class="box-title">Factures List</h3>
            </div>
            <div class="box-body">
              <table id="example1" class="table table-bordered">
                <thead>
                <th>Nom de l'employé</th>
                <th>Salaire</th>
                <th>Absences</th>
                <th>Montant de l'avance</th>
                <th>Salaire final</th>
                <th>Date de paiement</th>
                <th>Mois</th>
                <th>Statut</th>
                <th>Outils</th>
                </thead>
                <tbody>
                  <?php
                    $month_filter = isset($_GET['month']) ? $_GET['month'] : '';
                    $status_filter = isset($_GET['status']) ? $_GET['status'] : '';
                    $name_filter = isset($_GET['name']) ? $_GET['name'] : '';

                    $sql = "SELECT facture.*, employees.firstname, employees.lastname FROM facture 
                            LEFT JOIN employees ON facture.id_emplo_facture = employees.id 
                            WHERE 1=1";
                    if ($month_filter != '') $sql .= " AND facture.month = '$month_filter'";
                    if ($status_filter != '') $sql .= " AND facture.Ifpayed = '$status_filter'";
                    if ($name_filter != '') {
                        $name_filter = $conn->real_escape_string($name_filter);
                        $sql .= " AND (LOWER(employees.firstname) LIKE LOWER('%$name_filter%') 
                                    OR LOWER(employees.lastname) LIKE LOWER('%$name_filter%'))";
                    }

                    $query = $conn->query($sql);
                    while ($row = $query->fetch_assoc()) {
                      $status = $row['Ifpayed'] == 1 ? "<span class='badge bg-success'>Payée</span>" : "<button class='btn btn-success btn-sm btn-flat pay' data-id='" . $row['idfacture'] . "'>Payer</button>";
                      echo "
                          <tr>
                              <td>" . $row['firstname'] . " " . $row['lastname'] . "</td>
                              <td>" . number_format($row['salaryfacture'], 2) . "</td>
                              <td>" . $row['num_absence'] . "</td>
                              <td>" . number_format($row['tot_amount'], 2) . "</td>
                              <td>" . number_format($row['final_salary'], 2) . "</td>
                              <td>" . date('M d, Y', strtotime($row['date_ofpay_'])) . "</td>
                              <td>" . $row['month'] . "</td>
                              <td>" . $status . "</td>
                              <td>
                                  <a href='printfacture.php?idfacture=" . $row['idfacture'] . "' class='btn btn-info btn-sm btn-flat'><i class='fa fa-eye'></i> Voir</a>
                              </td>
                          </tr>
                      ";
                    }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </section>
  </div>

  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</div>

<script>
$(function(){
  $('.pay').click(function(){
    var id = $(this).data('id');
    if(confirm('Are you sure you want to mark this invoice as paid? This will reset absences and advance amounts for the employee.')) {
      $.post('facture.php', { idfacture: id, action: 'pay' }, function(response) {
        if(response == 'success'){
          location.reload();
        } else {
          alert('Failed to update status.');
        }
      });
    }
  });
});
$(document).ready(function(){
          $('#showCalcSection').click(function(){
            $('#calcSection').toggle();
          });

          $('#calculateTotal').click(function(){
    var selectedMonth = $('#calcMonth').val();
    if (selectedMonth == '') {
        alert("Veuillez sélectionner un mois.");
        return;
    }

    $.ajax({
        url: 'calculate_total.php',
        type: 'POST',
        data: { month: selectedMonth },
        dataType: 'json',
        success: function(response) {
            var totalAmount = parseFloat(response.total_amount.replace(',', '')); // Remove commas and convert to float
            var totalSalary = parseFloat(response.total_salary.replace(',', '')); // Remove commas and convert to float

            var totalSum = totalAmount + totalSalary;

            $('#resultTotal').html(`
                <h4>Total Facture pour ${selectedMonth} :</h4>
                <p><strong>Totaux des avances :</strong> ${response.total_amount} </p>
                <p><strong>Total Salaire Final :</strong> ${response.total_salary} </p>
                <p><strong>Total combiné (Avance + Salaire Final) :</strong> ${totalSum.toFixed(2)} </p>
            `);
        }
    });
});
        });

</script>

</body>
</html>
