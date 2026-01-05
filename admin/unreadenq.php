<?php  
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['aid']==0)) {
  header('location:logout.php');
  } else{

// Handle delete enquiry
if(isset($_GET['delid'])) {
    $delid = $_GET['delid'];
    $query = mysqli_query($con, "delete from tblcontact where ID='$delid'");
    if($query) {
        echo "<script>alert('Enquiry deleted successfully.');</script>";
        echo "<script>window.location.href ='unreadenq.php'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
        echo "<script>window.location.href ='unreadenq.php'</script>";
    }
}

// Handle delete all unread enquiries
if(isset($_GET['deleteall'])) {
    $query = mysqli_query($con, "delete from tblcontact where IsRead is null");
    if($query) {
        echo "<script>alert('All unread enquiries deleted successfully.');</script>";
        echo "<script>window.location.href ='unreadenq.php'</script>";
    } else {
        echo "<script>alert('Something went wrong. Please try again.');</script>";
        echo "<script>window.location.href ='unreadenq.php'</script>";
    }
}

?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>

  <title>College Admission Management System||Unread Enquiry</title>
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
           Unread Enquiry
          </h3>
          <div class="row breadcrumbs-top d-inline-block">
            <div class="breadcrumb-wrapper col-12">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a>
                </li>
            
                </li>
                <li class="breadcrumb-item active">Unread Enquiry
                </li>
                
              </ol>
            </div>
          </div>
        </div>
        <div class="content-header-right col-md-6 col-12">
          <div class="btn-group float-md-right">
            <a href="unreadenq.php?deleteall=1" onclick="return confirm('Are you sure you want to delete ALL unread enquiries? This action cannot be undone.')" class="btn btn-danger">
              <i class="la la-trash"></i> Delete All Unread Enquiries
            </a>
          </div>
        </div>
   
      </div>
      <div class="content-body">
        <!-- Input Mask start -->
   
        <!-- Formatter start -->
<table class="table mb-0">
 <thead>
             <tr>
                   <th>S.No</th>
                   <th>Name</th>
                    <th>Email</th>
                    <th>Enquiry Date</th>
                     <th>Action</th>
                  </tr>
              </thead>
               <?php
$ret=mysqli_query($con,"select * from tblcontact where IsRead is null");
$cnt=1;
$total_unread = mysqli_num_rows($ret);
if($total_unread > 0) {
    echo "<div class='alert alert-warning'><strong>Total Unread Enquiries: $total_unread</strong></div>";
    mysqli_data_seek($ret, 0); // Reset the result pointer to the beginning
    while ($row=mysqli_fetch_array($ret)) {
?>
              
               <tr class="gradeX">
                 <td><?php echo $cnt;?></td>
              
                  <td><?php  echo $row['Name'];?></td>
                                        <td><?php  echo $row['Email'];?></td>
                                        <td>
                                            <span class="badge badge-primary"><?php echo $row['EnquiryDate'];?></span>
                                        </td>
                                         <td>
                                            <a href="view-enquiry.php?viewid=<?php echo $row['ID'];?>" title="View Enquiry"><i class="la la-eye" aria-hidden="true"></i></a> &nbsp;
                                            <a href="unreadenq.php?delid=<?php echo $row['ID'];?>" onclick="return confirm('Are you sure you want to delete this enquiry?')" title="Delete Enquiry" style="color: red;"><i class="la la-trash" aria-hidden="true"></i></a>
                                         </td>
                </tr>
         <?php 
$cnt++;
    }
} else {
    echo "<tr><td colspan='5' class='text-center'><div class='alert alert-success'>No unread enquiries found.</div></td></tr>";
}
?>
   


</table>

</div>
      </div>
      </div>

    
  <!-- ////////////////////////////////////////////////////////////////////////////-->
<?php include('includes/footer.php');?>
  <!-- BEGIN VENDOR JS-->
 

</body>
</html>
<?php  } ?>
