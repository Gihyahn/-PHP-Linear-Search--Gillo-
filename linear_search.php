<!DOCTYPE html>
<html>
<head>
    <title>Linear Search Program</title>
</head>
<body>

<h2>Linear Search</h2>

<form method="post">
    Enter value to search: <br>
    <input type="text" name="searchValue" required> <br><br>
    <button type="submit">Search</button>
</form>

<?php

// Linear Search Function
function linearSearch($arr, $searchValue) {
    foreach ($arr as $index => $value) {
        if ($value == $searchValue) {
            return $index;  // Return the index if found
        }
    }
    return -1;  // Return -1 if not found
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Example array of 10 elements (you can customize this array)
    $arr = [15, 22, 35, 25, 78, 91, 45, 11, 56, 63];
    
    // Get the user input value
    $searchValue = $_POST["searchValue"];
    
    // Perform linear search
    $result = linearSearch($arr, $searchValue);
    
    if ($result != -1) {
        // If found, display the index
        echo "<h3>$searchValue found at index $result.</h3>";
    } else {
        // If not found
        echo "<h3>$searchValue not found.</h3>";
    }
}

?>

</body>
</html>
