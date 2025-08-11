<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
  <?php include 'includes/menubar.php'; ?>

<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">
    <div class="content-wrapper">
        <section class="content-header">
            <h1>
                Invoice Details
            </h1>
            <ol class="breadcrumb">
                <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
                <li><a href="facture.php">Factures</a></li>
                <li class="active"> Details de paie</li>
            </ol>
        </section>

        <section class="content">
            <?php
            if (isset($_GET['idfacture'])) {
                $idfacture = $_GET['idfacture'];

                // Fetch the invoice details
                $sql = "SELECT * FROM facture 
                        LEFT JOIN employees ON facture.name_empl = employees.id 
                        WHERE facture.idfacture = '$idfacture'";
                $query = $conn->query($sql);

                if ($query->num_rows > 0) {
                    $row = $query->fetch_assoc();
                    ?>

                    <div class="box">
                        <div class="box-header with-border">
                            <!-- Add the logo -->
                            <div class="logo-container">
                                <img src="img/cp.jpg" alt="Company Logo" class="logo">
                            </div>
                            <br>
                            <h3 class="box-title text-center">Bulletins de paie de  <?= $row['name_empl']; ?></h3>
                        </div>
                        <div class="box-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th> Nom Employee</th>
                                    <td><?= $row['name_empl']; ?></td>
                                </tr>
                                <tr>
                                    <th>Salaire</th>
                                    <td><?= number_format($row['salaryfacture'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Absences</th>
                                    <td><?= $row['num_absence']; ?></td>
                                </tr>
                                <tr>
                                    <th>montant Avance</th>
                                    <td><?= number_format($row['tot_amount'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Salaire final</th>
                                    <td><?= number_format($row['final_salary'], 2); ?></td>
                                </tr>
                                <tr>
                                    <th>Date de Payment</th>
                                    <td><?= date('M d, Y', strtotime($row['date_ofpay_'])); ?></td>
                                </tr>
                                <tr>
                                    <th>Mois</th>
                                    <td><?= $row['month']; ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="box-footer" id="action-buttons">
                            <button onclick="window.print();" class="btn btn-primary"><i class="fa fa-print"></i> Print</button>
                            <a href="facture.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to Factures</a>
                        </div>
                    </div>

                    <style>
                        /* Logo container styling */
                        .logo-container {
                            display: flex;
                            align-items: center;
                            margin-bottom: 20px;
                        }

                        .logo {
                            max-width: 150px;
                            margin-right: 20px; /* Space between logo and title */
                        }

                        /* Text alignment for the title */
                        .box-title {
                            text-align: center;
                        }

                        /* Hide action buttons during printing */
                        @media print {
                            #action-buttons {
                                display: none;
                            }

                            .content-wrapper, .box {
                                margin: 0;
                                padding: 0;
                                box-shadow: none;
                            }

                            .logo-container {
                                justify-content: flex-start; /* Ensure logo remains on the left */
                            }
                        }

                        /* Remove default browser print margins (headers/footers) */
                        @page {
                            margin: 0;
                        }
                    </style>

                    <?php
                } else {
                    echo "<div class='alert alert-danger'>Invoice not found.</div>";
                }
            } else {
                echo "<div class='alert alert-danger'>Invalid request.</div>";
            }
            ?>
        </section>
    </div>

    
</div>

<?php include 'includes/scripts.php'; ?>
</body>
</html>
