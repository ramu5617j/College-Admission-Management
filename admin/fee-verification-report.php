<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
} else {
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <title>VVIT || College Admission Management System | Fee Verification Report</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css" rel="stylesheet">
    <!-- Favicons -->
    <link rel="icon" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png" type="image/x-icon" />
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (2).png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (3).png">
    
    <style>
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-verified { background-color: #28a745; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .stat-number {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 1em;
            opacity: 0.9;
        }
    </style>
</head>
<body class="vertical-layout vertical-menu-modern 2-columns menu-expanded fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    <?php include('includes/header.php');?>
    <?php include('includes/leftbar.php');?>
    
    <div class="app-content content">
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">
                        Fee Verification Report
                    </h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Fee Verification Report</li>
                            </ol>
                        </div>
                    </div>
                </div>
                <div class="content-header-right col-md-6 col-12">
                    <div class="btn-group float-md-right">
                        <button class="btn btn-success" onclick="window.print()">
                            <i class="la la-print"></i> Print Report
                        </button>
                        <a href="verify-fees.php" class="btn btn-info">
                            <i class="la la-check-circle"></i> Back to Verification
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="content-body">
                <!-- Statistics Cards -->
                <div class="row">
                    <?php
                    // Get statistics
                    $total_fees = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblfees"));
                    $pending_fees = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblfees WHERE IsVerified = 0 OR IsVerified IS NULL"));
                    $verified_fees = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblfees WHERE IsVerified = 1"));
                    $rejected_fees = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tblfees WHERE IsVerified = 2"));
                    
                    $total_amount = mysqli_fetch_array(mysqli_query($con, "SELECT SUM(PaymentAmount) as total FROM tblfees WHERE IsVerified = 1"));
                    $total_verified_amount = $total_amount['total'] ?: 0;
                    ?>
                    
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card">
                            <div class="stat-number"><?php echo $total_fees; ?></div>
                            <div class="stat-label">Total Fee Submissions</div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card" style="background: linear-gradient(135deg, #ffc107 0%, #ff8c00 100%);">
                            <div class="stat-number"><?php echo $pending_fees; ?></div>
                            <div class="stat-label">Pending Verification</div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%);">
                            <div class="stat-number"><?php echo $verified_fees; ?></div>
                            <div class="stat-label">Verified Payments</div>
                        </div>
                    </div>
                    
                    <div class="col-xl-3 col-md-6 col-12">
                        <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #e83e8c 100%);">
                            <div class="stat-number"><?php echo $rejected_fees; ?></div>
                            <div class="stat-label">Rejected Payments</div>
                        </div>
                    </div>
                </div>

                <!-- Summary Information -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Verification Summary</h4>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h5>Financial Summary</h5>
                                            <p><strong>Total Verified Amount:</strong> ₹<?php echo number_format($total_verified_amount); ?></p>
                                            <p><strong>Verification Rate:</strong> <?php echo $total_fees > 0 ? round(($verified_fees / $total_fees) * 100, 2) : 0; ?>%</p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5>Status Distribution</h5>
                                            <p><strong>Pending:</strong> <?php echo $pending_fees; ?> (<?php echo $total_fees > 0 ? round(($pending_fees / $total_fees) * 100, 2) : 0; ?>%)</p>
                                            <p><strong>Verified:</strong> <?php echo $verified_fees; ?> (<?php echo $total_fees > 0 ? round(($verified_fees / $total_fees) * 100, 2) : 0; ?>%)</p>
                                            <p><strong>Rejected:</strong> <?php echo $rejected_fees; ?> (<?php echo $total_fees > 0 ? round(($rejected_fees / $total_fees) * 100, 2) : 0; ?>%)</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Report -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Detailed Fee Verification Report</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Student Name</th>
                                            <th>Email</th>
                                            <th>Payment Amount</th>
                                            <th>Mode of Payment</th>
                                            <th>Transaction Number</th>
                                            <th>Submission Date</th>
                                            <th>Verification Status</th>
                                            <th>Verified By</th>
                                            <th>Verification Date</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ret = mysqli_query($con, "SELECT f.*, u.FirstName, u.LastName, u.Email, u.MobileNumber, a.AdminName 
                                                                FROM tblfees f 
                                                                INNER JOIN tbluser u ON f.UserID = u.ID 
                                                                LEFT JOIN tbladmin a ON f.VerifiedBy = a.ID
                                                                ORDER BY f.SubmissionDate DESC");
                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($ret)) {
                                            $status_class = '';
                                            $status_text = '';
                                            
                                            if($row['IsVerified'] == 0 || $row['IsVerified'] == null) {
                                                $status_class = 'status-pending';
                                                $status_text = 'Pending';
                                            } elseif($row['IsVerified'] == 1) {
                                                $status_class = 'status-verified';
                                                $status_text = 'Verified';
                                            } elseif($row['IsVerified'] == 2) {
                                                $status_class = 'status-rejected';
                                                $status_text = 'Rejected';
                                            }
                                        ?>
                                        <tr>
                                            <td><?php echo $cnt;?></td>
                                            <td><?php echo $row['FirstName'] . ' ' . $row['LastName'];?></td>
                                            <td><?php echo $row['Email'];?></td>
                                            <td>₹<?php echo number_format($row['PaymentAmount']);?></td>
                                            <td><?php echo $row['ModeofPayments'];?></td>
                                            <td><?php echo $row['TransactionNumber'];?></td>
                                            <td><?php echo date('d-m-Y H:i', strtotime($row['SubmissionDate']));?></td>
                                            <td><span class="status-badge <?php echo $status_class;?>"><?php echo $status_text;?></span></td>
                                            <td><?php echo $row['AdminName'] ?: 'N/A';?></td>
                                            <td><?php echo $row['VerificationDate'] ? date('d-m-Y H:i', strtotime($row['VerificationDate'])) : 'N/A';?></td>
                                            <td><?php echo $row['VerificationRemark'] ?: 'N/A';?></td>
                                        </tr>
                                        <?php 
                                        $cnt++;
                                        } 
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Mode Analysis -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Payment Mode Analysis</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="row">
                                <?php
                                $payment_modes = mysqli_query($con, "SELECT ModeofPayments, COUNT(*) as count, SUM(PaymentAmount) as total_amount FROM tblfees GROUP BY ModeofPayments");
                                while($mode = mysqli_fetch_array($payment_modes)) {
                                ?>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5><?php echo $mode['ModeofPayments']; ?></h5>
                                            <h3 class="text-primary"><?php echo $mode['count']; ?></h3>
                                            <p>₹<?php echo number_format($mode['total_amount']); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>
</body>
</html>
<?php } ?>

