<?php
// database connection
$servername = "localhost";
$username = "root";
$password = "Vansh@123"; // <-- change this to your DB password
$database = "c_order"; // <-- change this to your DB name

$conn = new mysqli($servername, $username, $password, $database);

// check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// query orders
$sql = "SELECT id, order_id, customer_name, customer_contact, address, order_details, total_amount, status, created_at, completed_at FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order List</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #333;
            text-align: center;
        }
        th {
            background-color: #555;
            color: white;
        }
        button {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: green;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: darkgreen;
        }
    </style>
</head>
<body>

<h2>Order List</h2>

<?php
if ($result->num_rows > 0) {
    echo "<table id='ordersTable'>";
    echo "<tr>
            <th>ID</th>
            <th>Order ID</th>
            <th>Customer Name</th>
            <th>Contact</th>
            <th>Address</th>
            <th>Order Details</th>
            <th>Total Amount (₹)</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Completed At</th>
          </tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['id']."</td>
                <td>".$row['order_id']."</td>
                <td>".$row['customer_name']."</td>
                <td>".$row['customer_contact']."</td>
                <td>".$row['address']."</td>
                <td>".$row['order_details']."</td>
                <td>".$row['total_amount']."</td>
                <td>".$row['status']."</td>
                <td>".$row['created_at']."</td>
                <td>".($row['completed_at'] ? $row['completed_at'] : 'Not completed')."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No orders found.";
}

$conn->close();
?>

<!-- Button to download CSV -->
<button onclick="downloadTableAsCSV()">Download as CSV</button>

<script>
function downloadTableAsCSV() {
    var csv = [];
    var rows = document.querySelectorAll("table tr");
    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll("td, th");
        
        for (var j = 0; j < cols.length; j++) 
            row.push('"' + cols[j].innerText + '"');
        
        csv.push(row.join(","));
    }

    // Download CSV
    var csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
    
    var downloadLink = document.createElement("a");
    downloadLink.download = "orders.csv";
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = "none";
    
    document.body.appendChild(downloadLink);
    downloadLink.click();
}
</script>

</body>
</html>
