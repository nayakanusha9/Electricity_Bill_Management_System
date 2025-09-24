<?php
// Your query
$query = "SELECT * FROM complaints WHERE status = 'unprocessed'";

// Execute the query
$result = mysqli_query($conn, $query);

// Check if the query executed successfully
if ($result) {
    // Check if there are any rows in the result
    if (mysqli_num_rows($result) > 0) {
        // Loop through and fetch the rows
        while ($row = mysqli_fetch_assoc($result)) {
            echo "Complaint ID: " . $row['id'] . "<br>";
            // Process the row as needed
        }
    } else {
        echo "No unprocessed complaints found.";
    }
} else {
    // Query failed, output error
    echo "Query failed: " . mysqli_error($conn);
}
?>

