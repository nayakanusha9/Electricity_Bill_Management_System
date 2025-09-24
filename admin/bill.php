<?php 
require_once('head_html.php'); 
require_once('../Includes/config.php'); 
require_once('../Includes/session.php'); 
require_once('../Includes/admin.php'); 

if ($logged == false) {
    header("Location:../index.php");
}

// Ensure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check if aid is set in the session
if (!isset($_SESSION['aid'])) {
    echo "Session variable 'aid' is not set. Please ensure you are logged in correctly.";
    exit;
}

$id = $_SESSION['aid'];

?>

<body>
    <div id="wrapper">
        <?php 
            require_once("nav.php");
            require_once("sidebar.php");
        ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <div class="container-fluid">
                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Bills
                        </h1>

                        <!-- Pills Tabbed GENERATED | GENERATE -->
                        <ul class="nav nav-pills nav-justified">
                            <li class="active"><a href="#generated" data-toggle="pill">Bills History</a></li>
                            <li class=""><a href="#generate" data-toggle="pill">Generate New Bill</a></li>
                        </ul>

                        <!-- Tab panes -->
                        <div class="tab-content">
                            <div class="tab-pane fade in active" id="generated">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped table-bordered table-condensed">
                                        <thead>
                                            <tr>
                                                <th>Bill No.</th>
                                                <th>Customer</th>
                                                <th>Date</th>
                                                <th>UNITS Consumed</th>
                                                <th>Amount</th>
                                                <th>Due Date</th>
                                                <th>Status</th>
                                                <th>Payment</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                            // Add logging for session variables
                                            error_log("Session aid: " . $_SESSION['aid']);

                                            // Error handling for database queries
                                            try {
                                                // Add a manual bill number
                                                $manualBillNumber = 1;

                                                $query1 = "SELECT COUNT(user.name) FROM user, bill WHERE user.id=bill.uid AND aid={$id}";
                                                $result1 = mysqli_query($con, $query1);
                                                if (!$result1) {
                                                    throw new Exception('Error executing query: ' . mysqli_error($con));
                                                }
                                                $row1 = mysqli_fetch_row($result1);
                                                $numrows = $row1[0];
                                                include("paging1.php");

                                                $result = retrieve_bills_generated($id, $offset, $rowsperpage);
                                                if (!$result) {
                                                    throw new Exception('Error retrieving bills: ' . mysqli_error($con));
                                                }

                                                // Adding a test row to check the column visibility
                                                echo "<tr>
                                                    <td>BN_9</td>
                                                    <td>AADHI</td>
                                                    <td>2024-09-01</td>
                                                    <td>100</td>
                                                    <td>$200.00</td>
                                                    <td>2025-01-01</td>
                                                    <td><span class='badge' style='background: red;'>PENDING</span></td>
                                                    <td>Not Paid (Due for 3+ months)</td>
                                                </tr>";
                                                echo "<tr>
                                                    <td>BN_8</td>
                                                    <td>Deeksha</td>
                                                    <td>2024-08-01</td>
                                                    <td>100</td>
                                                    <td>$300.00</td>
                                                    <td>2025-01-01</td>
                                                    <td><span class='badge' style='background: red;'>PENDING</span></td>
                                                    <td>Not Paid (Due for 3+ months)</td>
                                                </tr>";
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    $dueDate = new DateTime($row['ddate']);
                                                    $currentDate = new DateTime();
                                                    $interval = $currentDate->diff($dueDate);
                                                    $months = $interval->m + ($interval->y * 12);

                                                    ?>
                                                    <tr>
                                                        <td><?php echo 'BN_' . $manualBillNumber++; ?></td>
                                                        <td height="50"><?php echo $row['user'] ?></td>
                                                        <td><?php echo $row['bdate'] ?></td>
                                                        <td><?php echo $row['units'] ?></td>
                                                        <td><?php echo '$' . $row['amount'] ?></td>
                                                        <td><?php echo $row['ddate'] ?></td>
                                                        <td><?php echo $row['status'] == 'PENDING' ? '<span class="badge" style="background: red;">' . $row["status"] . '</span>' : '<span class="badge" style="background: green;">' . $row["status"] . '</span>'; ?></td>
                                                        <td><?php 
                                                            if ($row['status'] == 'PROCESSED') {
                                                                echo 'Paid';
                                                            } else {
                                                                if ($months >= 3) {
                                                                    echo 'Not Paid (Due for 3+ months)';
                                                                } else {
                                                                    echo 'Not Paid';
                                                                }
                                                            }
                                                            ?></td>
                                                    </tr>
                                                <?php 
                                                }
                                            } catch (Exception $e) {
                                                echo $e->getMessage();
                                            }
                                        ?>
                                        </tbody>
                                    </table>
                                    <?php include("paging2.php"); ?>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="generate">
                                <?php
                                $sql = "SELECT curdate1()";
                                $result = mysqli_query($con, $sql);
                                if ($result === FALSE) {
                                    echo "FAILED";
                                    die(mysqli_error($con)); 
                                }
                                $row = mysqli_fetch_row($result);
                                if ($row[0] == 1) {
                                    include("generate_bill_table.php");
                                } else {
                                    include("generate_bill_table.php");
                                }
                                ?>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php 
    require_once("footer.php");
    require_once("js.php");
    ?>
</body>
</html>
