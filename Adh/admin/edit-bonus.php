<?php
include 'includes/session.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = 'No bonus ID specified.';
    header('location: bonus_payment.php');
    exit();
}

$bonus_id = $_GET['id'];

$sql = "SELECT * FROM bonus_payment WHERE bonus_id = '$bonus_id'";
$query = $conn->query($sql);

if ($query->num_rows < 1) {
    $_SESSION['error'] = 'Bonus record not found.';
    header('location: bonus_payment.php');
    exit();
}

$bonus = $query->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employee_id = $_POST['employee_id'];
    $bonus_amount = $_POST['bonus_amount'];
    $bonus_reason = $_POST['bonus_reason'];
    $bonus_date = $_POST['bonus_date'];

    $sql = "UPDATE bonus_payment 
            SET employee_id = '$employee_id', 
                bonus_amount = '$bonus_amount', 
                bonus_reason = '$bonus_reason', 
                bonus_date = '$bonus_date' 
            WHERE bonus_id = '$bonus_id'";
    
    if ($conn->query($sql)) {
        $_SESSION['success'] = 'Bonus payment updated successfully.';
        header('location: bonus_payment.php');
        exit();
    } else {
        $_SESSION['error'] = $conn->error;
    }
}
?>

<?php include 'includes/header.php'; ?>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/menubar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Edit Bonus Payment</h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li><a href="bonus_payment.php">Bonus</a></li>
                <li class="active">Editer Bonus</li>
            </ol>
        </section>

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
            ?>

            <form method="POST">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Editer Bonus </h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label for="employee_id">Employe</label>
                            <select class="form-control" id="employee_id" name="employee_id" required>
                                <?php
                                $sql = "SELECT id, firstname, lastname FROM employees ORDER BY firstname";
                                $query = $conn->query($sql);
                                while ($row = $query->fetch_assoc()) {
                                    $selected = ($row['id'] == $bonus['employee_id']) ? 'selected' : '';
                                    echo "<option value='" . $row['id'] . "' $selected>" . $row['firstname'] . " " . $row['lastname'] . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="bonus_amount">Bonus Montant</label>
                            <input type="number" class="form-control" id="bonus_amount" name="bonus_amount" value="<?php echo $bonus['bonus_amount']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="bonus_reason">Bonus Raison</label>
                            <input type="text" class="form-control" id="bonus_reason" name="bonus_reason" value="<?php echo $bonus['bonus_reason']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="bonus_date">Bonus Date</label>
                            <input type="date" class="form-control" id="bonus_date" name="bonus_date" value="<?php echo $bonus['bonus_date']; ?>" required>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="update" class="btn btn-primary">Update Bonus</button>
                        <a href="bonus_payment.php" class="btn btn-danger">Cancel</a>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <?php include 'includes/footer.php'; ?>
</div>
<?php include 'includes/scripts.php'; ?>
</body>
</html>
