<?php
// Include database connection
// Ensure database.php exists and contains your database connection logic
if (!file_exists('database.php')) {
    die("Error: database.php file not found. Please create it with your database connection details.");
}
require 'database.php';

// Check if the connection was successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// SQL query to retrieve customer and order information
// We join the customer, personal_details, and order tables to get all related data.
// Using LEFT JOIN to ensure all customers are listed even if they haven't placed an order yet,
// though based on your schema, every order has a customer_id.
$sql = "SELECT
            c.customer_id,
            c.full_name,
            pd.phone_number,
            pd.email_address,
            pd.address,
            pd.additional_note,
            o.order_id,
            o.dish_name,
            o.price
        FROM
            customer c
        LEFT JOIN
            personal_details pd ON c.customer_id = pd.customers_id
        LEFT JOIN
            `order` o ON c.customer_id = o.customer_id
        ORDER BY
            c.customer_id, o.order_id";

$result = mysqli_query($conn, $sql);

// Check for query execution errors
if (!$result) {
    die("Error executing query: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Customer and Order Details</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        h2 {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2em;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border-radius: 8px;
            overflow: hidden; /* Ensures rounded corners apply to table content */
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #ff8e53;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
            transition: background-color 0.3s ease;
        }
        .no-records {
            text-align: center;
            padding: 20px;
            color: #777;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Customer and Order Information</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Full Name</th>
                    <th>Phone Number</th>
                    <th>Email Address</th>
                    <th>Address</th>
                    <th>Additional Notes</th>
                    <th>Order ID</th>
                    <th>Dish Name</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['customer_id']); ?></td>
                    <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone_number']); ?></td>
                    <td><?php echo htmlspecialchars($row['email_address']); ?></td>
                    <td><?php echo htmlspecialchars($row['address']); ?></td>
                    <td><?php echo htmlspecialchars($row['additional_note'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['order_id'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['dish_name'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['price'] ? 'kshs' . $row['price'] : 'N/A'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p class="no-records">No customer or order records found.</p>
        <?php endif; ?>

        <?php
        // Close database connection
        mysqli_close($conn);
        ?>
    </div>
</body>
</html>
