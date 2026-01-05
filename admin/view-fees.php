<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{

// Handle fee verification from this page
if(isset($_POST['verify_fee'])) {
    $fee_id = $_POST['fee_id'];
    $verification_status = $_POST['verification_status'];
    $verification_remark = $_POST['verification_remark'];
    $admin_id = $_SESSION['aid'];
    
    if($verification_status == '1') {
        $query = mysqli_query($con, "UPDATE tblfees SET IsVerified='1', VerifiedBy='$admin_id', VerificationDate=NOW(), VerificationRemark='$verification_remark' WHERE ID='$fee_id'");
    } elseif($verification_status == '2') {
        $query = mysqli_query($con, "UPDATE tblfees SET IsVerified='2', VerifiedBy='$admin_id', VerificationDate=NOW(), VerificationRemark='$verification_remark' WHERE ID='$fee_id'");
    }
    
    if($query) {
        echo "<script>alert('Fee verification updated successfully.');</script>";
        echo "<script>window.location.href ='view-fees.php?docid=".$_GET['docid']."'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
    }
}

  ?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>

  <title>College Admission Management System</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700"
  rel="stylesheet">
  <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css"
  rel="stylesheet">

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
    </style>

</head>
<body class="vertical-layout vertical-menu-modern 2-columns   menu-expanded fixed-navbar"
data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
<?php include('includes/header.php');?>
<?php include('includes/leftbar.php');?>
  <div class="app-content content">
    <div class="content-wrapper">
      <div class="content-header row">
        <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
          <h3 class="content-header-title mb-0 d-inline-block">
           Admission Fees
          </h3>
          <div class="row breadcrumbs-top d-inline-block">
            <div class="breadcrumb-wrapper col-12">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a>
                </li>
            
                </li>
                <li class="breadcrumb-item active">Admission Fees
                </li>
                
              </ol>
            </div>
          </div>
        </div>
        <div class="content-header-right col-md-6 col-12">
          <div class="btn-group float-md-right">
            <a href="verify-fees.php" class="btn btn-info">
              <i class="la la-check-circle"></i> Fee Verification
            </a>
          </div>
        </div>
   
      </div>
      <div class="content-body">
        <!-- Input Mask start -->
   
        <!-- Formatter start -->
<?php 
$stufid=$_GET['docid'];
if($stufid=="")
{ ?>
  <p style="font-size:16px; color:red" align="center">Student not submitted fees yet. </p>

<?php  } else { 

$query=mysqli_query($con,"select * from tblfees where  ID=$stufid");
$rw=mysqli_num_rows($query);
if($rw>0)
{
while($row=mysqli_fetch_array($query)){
?>


<table class="table mb-0">
<tr>
  <th>Payment Amount</th>
  <td>₹<?php echo number_format($row['PaymentAmount']);?></td>
</tr>
<tr>
  <th>Mode of Payment</th>
  <td><?php echo $row['ModeofPayments'];?></td>
</tr>
<tr>
  <th>Transaction Number</th>
  <td><?php echo $row['TransactionNumber'];?></td>
</tr>
<tr>
  <th>Date of Transaction</th>
  <td><?php echo $row['DateofTransaction'];?></td>
</tr>
<tr>
  <th>Submission Date</th>
  <td><?php echo date('d-m-Y H:i:s', strtotime($row['SubmissionDate']));?></td>
</tr>
<tr>
  <th>Verification Status</th>
  <td>
    <?php 
    if($row['IsVerified'] == 0 || $row['IsVerified'] == null) {
        echo '<span class="badge badge-warning">Pending Verification</span>';
    } elseif($row['IsVerified'] == 1) {
        echo '<span class="badge badge-success">Verified</span>';
    } elseif($row['IsVerified'] == 2) {
        echo '<span class="badge badge-danger">Rejected</span>';
    }
    ?>
  </td>
</tr>
<?php if($row['IsVerified'] != 0 && $row['IsVerified'] != null) { ?>
<tr>
  <th>Verified By</th>
  <td>Admin ID: <?php echo $row['VerifiedBy'];?></td>
</tr>
<tr>
  <th>Verification Date</th>
  <td><?php echo date('d-m-Y H:i:s', strtotime($row['VerificationDate']));?></td>
</tr>
<?php if($row['VerificationRemark']) { ?>
<tr>
  <th>Verification Remarks</th>
  <td><?php echo $row['VerificationRemark'];?></td>
</tr>
<?php } ?>
<?php } ?>
</table>

<?php if($row['IsVerified'] == 0 || $row['IsVerified'] == null) { ?>
<!-- Verification Form -->
<div class="card" style="margin-top: 20px;">
    <div class="card-header">
        <h4 class="card-title">Verify Fee Payment</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form method="POST" action="">
                <input type="hidden" name="fee_id" value="<?php echo $row['ID'];?>">
                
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
                    <textarea name="verification_remark" class="form-control" rows="3" placeholder="Enter your remarks about this verification..." required></textarea>
                </div>
                
                <div class="form-group">
                    <button type="submit" name="verify_fee" class="btn btn-primary">Submit Verification</button>
                    <a href="verify-fees.php" class="btn btn-info">Go to Fee Verification Page</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php } ?>





<?php } } }  ?>

 
     


      </div>
    </div>
  </div>
  <!-- ////////////////////////////////////////////////////////////////////////////-->
<?php include('includes/footer.php');?>
  <!-- BEGIN VENDOR JS-->
 

</body>
</html>
<?php  } ?>
