<?php
session_start();
if(isset($_SESSION["userid"])){
echo $_SESSION["userid"];
}else {
    header("Location: main.html");
    exit();
}
?>
<?php


// Database credentials
$host = 'localhost'; 
$db = 'u362391755_partner';
$user = 'u362391755_partner';
$pass = 'Partner@@@123';

// Create a connection to the database
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure session userid is set
if (isset($_SESSION["userid"])) {
    $partnerid = $_SESSION["userid"];

    // Prepare SQL query to select the status
    $sql = "SELECT status FROM partner_details WHERE partnerid = ?";
    
    // Prepare the statement
    if ($stmt = $conn->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("s", $partnerid); // assuming partnerid is a string (change to 'i' if it's an integer)
        
        // Execute the statement
        $stmt->execute();
        
        // Bind result
        $stmt->bind_result($status);
        
        // Fetch the result
        if ($stmt->fetch()) {
            echo "Partner status: " . $status;
            if($status=="Pending"){
                header("Location: pending.html");
            }elseif ($status=="Blocked") {
                   header("Location: blocked.html");
            }else{
                header("Location: dashboard.php");
            }
        } else {
            echo "No partner found with this ID.";
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "Error in query preparation: " . $conn->error;
    }
} else {
    echo "Session partnerid is not set.";
}

// Close the connection
$conn->close();
?>
<html>
    <head>
        
    </head>
    <body>
        <a href="logout.php">logout</a>
    </body>
</html>