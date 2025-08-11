<?php
include 'includes/session.php';
include 'includes/header.php';

if(isset($_POST['delete'])){
    $absence_id = $_POST['absence_id'];

    // Delete absence
    $sql = "DELETE FROM absence WHERE id = '$absence_id'";
    if($conn->query($sql)){
        $_SESSION['success'] = 'Absence deleted successfully';
    } else {
        $_SESSION['error'] = 'Failed to delete absence';
    }

    // Redirect after deletion
    header('location: absence.php');
    exit();  // Exit to ensure no further processing is done
}
?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
        Delete Absence
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="absence.php">Absences</a></li>
        <li class="active">Delete Absence</li>
      </ol>
    </section>
    
    <!-- Main content -->
    <section class="content">
      <?php
        if(isset($_SESSION['error'])){
          echo "
            <div class='alert alert-danger alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-warning'></i> Error!</h4>
              ".$_SESSION['error']."
            </div>
          ";
          unset($_SESSION['error']);
        }
        if(isset($_SESSION['success'])){
          echo "
            <div class='alert alert-success alert-dismissible'>
              <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
              <h4><i class='icon fa fa-check'></i> Success!</h4>
              ".$_SESSION['success']."
            </div>
          ";
          unset($_SESSION['success']);
        }
      ?>

      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header with-border">
              <a href="absence.php" class="btn btn-primary btn-sm btn-flat"><i class="fa fa-arrow-left"></i> Back to Absences</a>
            </div>
            <div class="box-body">
              <?php
                if(isset($_GET['id'])){
                  $id = $_GET['id'];
                  $sql = "SELECT * FROM absence WHERE id = '$id'";
                  $query = $conn->query($sql);
                  $row = $query->fetch_assoc();
                }
              ?>
              <form action="" method="POST">
                <p>Are you sure you want to delete the absence record of <strong><?php echo $row['employee_id']; ?> - <?php echo $row['date']; ?>?</strong></p>
                <div class="form-group">
                  <button type="submit" name="delete" class="btn btn-danger btn-flat"><i class="fa fa-trash"></i> Delete</button>
                </div>
                <input type="hidden" name="absence_id" value="<?php echo $row['id']; ?>">
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>   
  </div>
  
  <?php include 'includes/footer.php'; ?>
  <?php include 'includes/scripts.php'; ?>
</div>
</body>
</html>
