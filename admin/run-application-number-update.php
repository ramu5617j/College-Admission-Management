<?php
// Simple script to run the application number database updates
// This script should be run once to set up the application number feature

include('includes/dbconnection.php');

echo "<h2>Application Number Feature Setup</h2>";

try {
    // Step 1: Add ApplicationNumber column if it doesn't exist
    echo "<p>Step 1: Adding ApplicationNumber column...</p>";
    $check_column = mysqli_query($con, "SHOW COLUMNS FROM tbladmapplications LIKE 'ApplicationNumber'");
    
    if (mysqli_num_rows($check_column) == 0) {
        $add_column = mysqli_query($con, "ALTER TABLE tbladmapplications ADD COLUMN ApplicationNumber VARCHAR(20) UNIQUE AFTER ID");
        if ($add_column) {
            echo "<p style='color: green;'>✓ ApplicationNumber column added successfully!</p>";
        } else {
            throw new Exception("Failed to add ApplicationNumber column: " . mysqli_error($con));
        }
    } else {
        echo "<p style='color: blue;'>✓ ApplicationNumber column already exists!</p>";
    }
    
    // Step 2: Add index for better performance
    echo "<p>Step 2: Adding index for ApplicationNumber...</p>";
    $add_index = mysqli_query($con, "ALTER TABLE tbladmapplications ADD INDEX idx_application_number (ApplicationNumber)");
    if ($add_index) {
        echo "<p style='color: green;'>✓ Index added successfully!</p>";
    } else {
        echo "<p style='color: orange;'>⚠ Index might already exist or failed to add: " . mysqli_error($con) . "</p>";
    }
    
    // Step 3: Assign numbers to existing applications
    echo "<p>Step 3: Assigning application numbers to existing applications...</p>";
    $applications_query = mysqli_query($con, "SELECT ID, CourseApplieddate FROM tbladmapplications WHERE ApplicationNumber IS NULL OR ApplicationNumber = '' ORDER BY ID");
    
    $assigned_count = 0;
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
        }
    }
    
    echo "<p style='color: green;'>✓ Successfully assigned application numbers to $assigned_count applications!</p>";
    
    // Step 4: Show summary
    echo "<h3>Summary:</h3>";
    $total_apps = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM tbladmapplications"));
    $apps_with_numbers = mysqli_fetch_array(mysqli_query($con, "SELECT COUNT(*) as total FROM tbladmapplications WHERE ApplicationNumber IS NOT NULL AND ApplicationNumber != ''"));
    
    echo "<ul>";
    echo "<li>Total Applications: " . $total_apps['total'] . "</li>";
    echo "<li>Applications with Numbers: " . $apps_with_numbers['total'] . "</li>";
    echo "<li>Applications without Numbers: " . ($total_apps['total'] - $apps_with_numbers['total']) . "</li>";
    echo "</ul>";
    
    // Show sample application numbers
    echo "<h3>Sample Application Numbers:</h3>";
    $sample_query = mysqli_query($con, "SELECT ID, ApplicationNumber, CourseApplied, CourseApplieddate FROM tbladmapplications WHERE ApplicationNumber IS NOT NULL ORDER BY ID LIMIT 5");
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr><th>ID</th><th>Application Number</th><th>Course</th><th>Date</th></tr>";
    while ($sample = mysqli_fetch_array($sample_query)) {
        echo "<tr>";
        echo "<td>" . $sample['ID'] . "</td>";
        echo "<td><strong>" . $sample['ApplicationNumber'] . "</strong></td>";
        echo "<td>" . $sample['CourseApplied'] . "</td>";
        echo "<td>" . date('d-m-Y', strtotime($sample['CourseApplieddate'])) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<h3 style='color: green;'>✓ Application Number feature setup completed successfully!</h3>";
    echo "<p><strong>Next Steps:</strong></p>";
    echo "<ul>";
    echo "<li>New applications will automatically get application numbers</li>";
    echo "<li>Application numbers are displayed in admin views</li>";
    echo "<li>Users will see their application number when they submit applications</li>";
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='dashboard.php'>← Back to Dashboard</a></p>";
?>
