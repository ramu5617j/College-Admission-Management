<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

// Check if admin is logged in
if (strlen($_SESSION['aid']) == 0) {
    header('location:logout.php');
} else {
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
<head>
    <title>VVIT || College Admission Management System | Assign Application Numbers</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Quicksand:300,400,500,700" rel="stylesheet">
    <link href="https://maxcdn.icons8.com/fonts/line-awesome/1.1/css/line-awesome.min.css" rel="stylesheet">
    <!-- Favicons -->
    <link rel="icon" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png" type="image/x-icon" />
    <link rel="apple-touch-icon" sizes="180x180" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (1).png">
    <link rel="icon" type="image/png" sizes="32x32" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (2).png">
    <link rel="icon" type="image/png" sizes="16x16" href="../assets/images/favicon/Gemini_Generated_Image_974frl974frl974f (3).png">
    
    <style>
        .success-message {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error-message {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .info-message {
            background-color: #d1ecf1;
            border: 1px solid #bee5eb;
            color: #0c5460;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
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
                        Assign Application Numbers
                    </h3>
                    <div class="row breadcrumbs-top d-inline-block">
                        <div class="breadcrumb-wrapper col-12">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                                <li class="breadcrumb-item active">Assign Application Numbers</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content-body">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Application Number Assignment</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <?php
                            // Handle the assignment process
                            if (isset($_POST['assign_numbers'])) {
                                try {
                                    // First, check if ApplicationNumber column exists
                                    $check_column = mysqli_query($con, "SHOW COLUMNS FROM tbladmapplications LIKE 'ApplicationNumber'");
                                    
                                    if (mysqli_num_rows($check_column) == 0) {
                                        // Add the ApplicationNumber column if it doesn't exist
                                        $add_column = mysqli_query($con, "ALTER TABLE tbladmapplications ADD COLUMN ApplicationNumber VARCHAR(20) UNIQUE AFTER ID");
                                        
                                        if (!$add_column) {
                                            throw new Exception("Failed to add ApplicationNumber column: " . mysqli_error($con));
                                        }
                                        
                                        echo '<div class="success-message">ApplicationNumber column added successfully!</div>';
                                    }
                                    
                                    // Get all applications without application numbers
                                    $applications_query = mysqli_query($con, "SELECT ID, CourseApplieddate FROM tbladmapplications WHERE ApplicationNumber IS NULL OR ApplicationNumber = '' ORDER BY ID");
                                    
                                    $assigned_count = 0;
                                    $errors = array();
                                    
                                    while ($app = mysqli_fetch_array($applications_query)) {
                                        $app_id = $app['ID'];
                                        $app_date = $app['CourseApplieddate'];
                                        $year = date('Y', strtotime($app_date));
                                        
                                        // Generate application number: VVIT-YYYY-XXXXX
                                        $app_number = 'VVIT-' . $year . '-' . str_pad($app_id, 5, '0', STR_PAD_LEFT);
                                        
                                        // Update the application with the generated number
                                        $update_query = mysqli_query($con, "UPDATE tbladmapplications SET ApplicationNumber = '$app_number' WHERE ID = '$app_id'");
                                        
                                        if ($update_query) {
                                            $assigned_count++;
                                        } else {
                                            $errors[] = "Failed to assign number to application ID: $app_id";
                                        }
                                    }
                                    
                                    if ($assigned_count > 0) {
                                        echo '<div class="success-message">Successfully assigned application numbers to ' . $assigned_count . ' applications!</div>';
                                    }
                                    
                                    if (!empty($errors)) {
                                        echo '<div class="error-message">Some errors occurred:<br>' . implode('<br>', $errors) . '</div>';
                                    }
                                    
                                } catch (Exception $e) {
                                    echo '<div class="error-message">Error: ' . $e->getMessage() . '</div>';
                                }
                            }
                            
                            // Show current status
                            $total_apps = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM tbladmapplications"));
                            $apps_with_numbers = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM tbladmapplications WHERE ApplicationNumber IS NOT NULL AND ApplicationNumber != ''"));
                            $apps_without_numbers = $total_apps['total'] - $apps_with_numbers['total'];
                            ?>
                            
                            <div class="info-message">
                                <h5>Current Status:</h5>
                                <ul>
                                    <li><strong>Total Applications:</strong> <?php echo $total_apps['total']; ?></li>
                                    <li><strong>Applications with Numbers:</strong> <?php echo $apps_with_numbers['total']; ?></li>
                                    <li><strong>Applications without Numbers:</strong> <?php echo $apps_without_numbers; ?></li>
                                </ul>
                            </div>
                            
                            <?php if ($apps_without_numbers > 0) { ?>
                            <form method="POST">
                                <div class="alert alert-warning">
                                    <h5>Action Required</h5>
                                    <p>There are <?php echo $apps_without_numbers; ?> applications without application numbers. Click the button below to assign numbers to all existing applications.</p>
                                    <p><strong>Note:</strong> This will generate application numbers in the format: VVIT-YYYY-XXXXX</p>
                                </div>
                                <button type="submit" name="assign_numbers" class="btn btn-primary" onclick="return confirm('Are you sure you want to assign application numbers to all existing applications?')">
                                    <i class="la la-plus"></i> Assign Application Numbers
                                </button>
                            </form>
                            <?php } else { ?>
                            <div class="success-message">
                                <h5>All Set!</h5>
                                <p>All applications already have application numbers assigned.</p>
                            </div>
                            <?php } ?>
                            
                            <!-- Show sample of application numbers -->
                            <div class="mt-4">
                                <h5>Sample Application Numbers:</h5>
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Application ID</th>
                                                <th>Application Number</th>
                                                <th>Course Applied</th>
                                                <th>Application Date</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sample_query = mysqli_query($con, "SELECT ID, ApplicationNumber, CourseApplied, CourseApplieddate, AdminStatus FROM tbladmapplications WHERE ApplicationNumber IS NOT NULL ORDER BY ID LIMIT 10");
                                            while ($sample = mysqli_fetch_array($sample_query)) {
                                                $status = '';
                                                if ($sample['AdminStatus'] == '1') $status = '<span class="badge badge-success">Selected</span>';
                                                elseif ($sample['AdminStatus'] == '2') $status = '<span class="badge badge-danger">Rejected</span>';
                                                else $status = '<span class="badge badge-warning">Pending</span>';
                                                
                                                echo '<tr>';
                                                echo '<td>' . $sample['ID'] . '</td>';
                                                echo '<td><strong>' . $sample['ApplicationNumber'] . '</strong></td>';
                                                echo '<td>' . $sample['CourseApplied'] . '</td>';
                                                echo '<td>' . date('d-m-Y', strtotime($sample['CourseApplieddate'])) . '</td>';
                                                echo '<td>' . $status . '</td>';
                                                echo '</tr>';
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
    </div>

    <?php include('includes/footer.php');?>
</body>
</html>
<?php } ?>
