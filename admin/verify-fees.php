<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
} else {

// Handle fee verification
if(isset($_POST['verify_fee'])) {
    $fee_id = $_POST['fee_id'];
    $verification_status = $_POST['verification_status'];
    $verification_remark = $_POST['verification_remark'];
    $admin_id = $_SESSION['aid'];
    
    if($verification_status == '1') {
        // Verified
        $query = mysqli_query($con, "UPDATE tblfees SET IsVerified='1', VerifiedBy='$admin_id', VerificationDate=NOW(), VerificationRemark='$verification_remark' WHERE ID='$fee_id'");
    } elseif($verification_status == '2') {
        // Rejected
        $query = mysqli_query($con, "UPDATE tblfees SET IsVerified='2', VerifiedBy='$admin_id', VerificationDate=NOW(), VerificationRemark='$verification_remark' WHERE ID='$fee_id'");
    }
    
    if($query) {
        echo "<script>alert('Fee verification updated successfully.');</script>";
        echo "<script>window.location.href ='verify-fees.php'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
        echo "<script>window.location.href ='verify-fees.php'</script>";
    }
}

?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <title>VVIT || College Admission Management System | Fee Verification</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css" rel="stylesheet">
    <!-- Favicons -->
    <link rel="icon" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png" type="image/x-icon" />
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (2).png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (3).png">
    
    <style>
        .errorWrap {
            padding: 10px;
            margin: 20px 0 0px 0;
            background: #fff;
            border-left: 4px solid #dd3d36;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .succWrap{
            padding: 10px;
            margin: 0 0 20px 0;
            background: #fff;
            border-left: 4px solid #5cb85c;
            -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
            box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; color: #000; }
        .status-verified { background-color: #28a745; color: #fff; }
        .status-rejected { background-color: #dc3545; color: #fff; }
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
                        Fee Verification
                    </h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Fee Verification</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-body">
                <!-- Filter Section -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Filter Fees</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <label>Verification Status:</label>
                                    <select class="form-control" id="statusFilter" onchange="filterFees()">
                                        <option value="">All</option>
                                        <option value="0">Pending</option>
                                        <option value="1">Verified</option>
                                        <option value="2">Rejected</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Payment Mode:</label>
                                    <select class="form-control" id="modeFilter" onchange="filterFees()">
                                        <option value="">All</option>
                                        <option value="Credit Card">Credit Card</option>
                                        <option value="Debit Card">Debit Card</option>
                                        <option value="E-Wallet">E-Wallet</option>
                                        <option value="UPI">UPI</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fees Table -->
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Fee Payment Records</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered" id="feesTable">
                                    <thead>
                                        <tr>
                                            <th>S.No</th>
                                            <th>Student Name</th>
                                            <th>Email</th>
                                            <th>Payment Amount</th>
                                            <th>Mode of Payment</th>
                                            <th>Transaction Number</th>
                                            <th>Date of Transaction</th>
                                            <th>Submission Date</th>
                                            <th>Verification Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ret = mysqli_query($con, "SELECT f.*, u.FirstName, u.LastName, u.Email, u.MobileNumber 
                                                                FROM tblfees f 
                                                                INNER JOIN tbluser u ON f.UserID = u.ID 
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
                                            <td><?php echo $row['DateofTransaction'];?></td>
                                            <td><?php echo date('d-m-Y H:i', strtotime($row['SubmissionDate']));?></td>
                                            <td><span class="status-badge <?php echo $status_class;?>"><?php echo $status_text;?></span></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary" onclick="openVerificationModal(<?php echo $row['ID'];?>, '<?php echo $row['FirstName'] . ' ' . $row['LastName'];?>', <?php echo $row['PaymentAmount'];?>, '<?php echo $row['ModeofPayments'];?>', <?php echo $row['TransactionNumber'];?>, '<?php echo $row['DateofTransaction'];?>', '<?php echo $row['VerificationRemark'];?>', <?php echo $row['IsVerified'];?>)">
                                                    <i class="la la-check"></i> Verify
                                                </button>
                                            </td>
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
            </div>
        </div>
    </div>

    <!-- Verification Modal -->
    <div class="modal fade" id="verificationModal" tabindex="-1" role="dialog" aria-labelledby="verificationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="verificationModalLabel">Verify Fee Payment</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" name="fee_id" id="modal_fee_id">
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Student Name:</strong></label>
                                    <p id="modal_student_name"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Payment Amount:</strong></label>
                                    <p id="modal_payment_amount"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Mode of Payment:</strong></label>
                                    <p id="modal_payment_mode"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Transaction Number:</strong></label>
                                    <p id="modal_transaction_number"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Date of Transaction:</strong></label>
                                    <p id="modal_transaction_date"></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label><strong>Current Status:</strong></label>
                                    <p id="modal_current_status"></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Verification Decision:</strong></label>
                            <select name="verification_status" class="form-control" required>
                                <option value="">Select Decision</option>
                                <option value="1">Verify Payment</option>
                                <option value="2">Reject Payment</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label><strong>Verification Remarks:</strong></label>
                            <textarea name="verification_remark" class="form-control" rows="3" placeholder="Enter your remarks about this verification..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="verify_fee" class="btn btn-primary">Submit Verification</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php include('includes/footer.php');?>

    <script>
        function openVerificationModal(feeId, studentName, paymentAmount, paymentMode, transactionNumber, transactionDate, verificationRemark, currentStatus) {
            document.getElementById('modal_fee_id').value = feeId;
            document.getElementById('modal_student_name').textContent = studentName;
            document.getElementById('modal_payment_amount').textContent = '₹' + paymentAmount.toLocaleString();
            document.getElementById('modal_payment_mode').textContent = paymentMode;
            document.getElementById('modal_transaction_number').textContent = transactionNumber;
            document.getElementById('modal_transaction_date').textContent = transactionDate;
            
            let statusText = 'Pending';
            if(currentStatus == 1) statusText = 'Verified';
            else if(currentStatus == 2) statusText = 'Rejected';
            
            document.getElementById('modal_current_status').textContent = statusText;
            
            if(verificationRemark) {
                document.querySelector('textarea[name="verification_remark"]').value = verificationRemark;
            }
            
            $('#verificationModal').modal('show');
        }

        function filterFees() {
            const statusFilter = document.getElementById('statusFilter').value;
            const modeFilter = document.getElementById('modeFilter').value;
            const table = document.getElementById('feesTable');
            const rows = table.getElementsByTagName('tr');

            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const statusCell = row.cells[8]; // Status column
                const modeCell = row.cells[4]; // Mode column
                
                let statusMatch = true;
                let modeMatch = true;
                
                if (statusFilter !== '') {
                    const statusText = statusCell.textContent.trim();
                    if (statusFilter === '0' && statusText !== 'Pending') statusMatch = false;
                    if (statusFilter === '1' && statusText !== 'Verified') statusMatch = false;
                    if (statusFilter === '2' && statusText !== 'Rejected') statusMatch = false;
                }
                
                if (modeFilter !== '') {
                    const modeText = modeCell.textContent.trim();
                    if (modeText !== modeFilter) modeMatch = false;
                }
                
                if (statusMatch && modeMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }
    </script>
</body>
</html>
<?php } ?>

