<?php
// Include database connection
if (!file_exists('database.php')) {
    die("Error: database.php file not found.");
}
require 'database.php';

// Define dish prices (temporary solution; ideally, use a menu table)
$dish_prices = [
    'Artisan Pizza' => '1934',
    'Gourmet Burger' => '1419',
    'Sushi Deluxe' => '2334',
    'Avocado Salad' => '1288'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input values
    $full_name = htmlspecialchars(trim($_POST['fullname']));
    $phone_number = htmlspecialchars(trim($_POST['phone_number']));
    $email_address = htmlspecialchars(trim($_POST['email_address']));
    $address = htmlspecialchars(trim($_POST['address']));
    $dish = htmlspecialchars(trim($_POST['dish']));
    $notes = isset($_POST['notes']) ? htmlspecialchars(trim($_POST['notes'])) : null;

    // Get price based on selected dish
    $price = isset($dish_prices[$dish]) ? $dish_prices[$dish] : null;

    // Validate required fields
    if (empty($full_name) || empty($phone_number) || empty($email_address) || empty($address) || empty($dish) || empty($price)) {
        $error = "Please fill in all required fields.";
    } elseif (!filter_var($email_address, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // Start transaction
        mysqli_begin_transaction($conn);

        try {
            // Insert into customer table
            $sql_customer = "INSERT INTO customer (full_name) VALUES (?)";
            $stmt_customer = mysqli_prepare($conn, $sql_customer);
            mysqli_stmt_bind_param($stmt_customer, "s", $full_name);
            mysqli_stmt_execute($stmt_customer);
            $customer_id = mysqli_insert_id($conn); // Get the last inserted customer_id
            mysqli_stmt_close($stmt_customer);

            // Insert into personal_details table
            $sql_personal = "INSERT INTO personal_details (phone_number, email_address, address, additional_note, customers_id) VALUES (?, ?, ?, ?, ?)";
            $stmt_personal = mysqli_prepare($conn, $sql_personal);
            mysqli_stmt_bind_param($stmt_personal, "ssssi", $phone_number, $email_address, $address, $notes, $customer_id);
            mysqli_stmt_execute($stmt_personal);
            mysqli_stmt_close($stmt_personal);

            // Insert into order table
            $sql_order = "INSERT INTO `order` (dish_name, price, customer_id) VALUES (?, ?, ?)";
            $stmt_order = mysqli_prepare($conn, $sql_order);
            mysqli_stmt_bind_param($stmt_order, "ssi", $dish, $price, $customer_id);
            mysqli_stmt_execute($stmt_order);
            mysqli_stmt_close($stmt_order);

            // Commit transaction
            mysqli_commit($conn);
            $success = "Order placed successfully!";

        } catch (Exception $e) {
            // Rollback transaction on error
            mysqli_rollback($conn);
            $error = "Error: " . htmlspecialchars($e->getMessage());
        }
    }
    mysqli_close($conn);
}

// Close connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Place Your Order - TastyBites</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #fff8f1;
      padding: 40px;
    }
    .form-container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h2 {
      color: #ff6b6b;
      margin-bottom: 20px;
      text-align: center;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input, textarea, select {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      background-color: #ff8e53;
      color: white;
      padding: 12px 20px;
      border: none;
      margin-top: 20px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
    }
    button:hover {
      background-color: #ff6b6b;
    }
    .message {
      text-align: center;
      margin-bottom: 20px;
      padding: 10px;
      border-radius: 6px;
    }
    .success {
      background-color: #dff0d8;
      color: #3c763d;
    }
    .error {
      background-color: #f2dede;
      color: #a94442;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Delivery Details</h2>
    <?php if (isset($success)): ?>
      <div class="message success"><?php echo htmlspecialchars($success); ?></div>
    <?php elseif (isset($error)): ?>
      <div class="message error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="order.php" method="POST">
      <label for="fullname">Full Name</label>
      <input type="text" id="fullname" name="fullname" required>

      <label for="phone_number">Phone Number</label>
      <input type="tel" id="phone_number" name="phone_number" required>

      <label for="email_address">Email Address</label>
      <input type="email" id="email_address" name="email_address" required>

      <label for="address">Delivery Address</label>
      <textarea id="address" name="address" rows="3" required></textarea>

      <label for="dish">Select Dish</label>
      <select id="dish" name="dish" required>
        <option value="">-- Select a Dish --</option>
        <option value="Artisan Pizza">Artisan Pizza</option>
        <option value="Gourmet Burger">Gourmet Burger</option>
        <option value="Sushi Deluxe">Sushi Deluxe</option>
        <option value="Avocado Salad">Avocado Salad</option>
      </select>

      <label for="notes">Additional Notes</label>
      <textarea id="notes" name="notes" rows="2" placeholder="e.g. No onions, extra spicy"></textarea>

      <button type="submit">Submit Order</button>
    </form>
  </div>
</body>
</html>