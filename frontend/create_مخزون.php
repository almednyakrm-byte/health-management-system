**create_مخزون.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/db.php';

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $quantity = trim($_POST['quantity']);
    $unit_price = trim($_POST['unit_price']);

    if (!empty($name) && !empty($quantity) && !empty($unit_price)) {
        // Insert data into database
        $query = "INSERT INTO مخزون (name, quantity, unit_price) VALUES ('$name', '$quantity', '$unit_price')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_مخزون.php');
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مخزون جديد</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .emerald-600 {
            color: #008751;
        }
        .teal-500 {
            color: #009688;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded shadow-md">
        <h1 class="text-lg font-bold mb-4">إضافة مخزون جديد</h1>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="block text-sm font-bold mb-2">اسم المخزون:</label>
                <input type="text" id="name" name="name" class="block w-full p-2 border border-gray-400 rounded" required>
            </div>
            <div class="mb-4">
                <label for="quantity" class="block text-sm font-bold mb-2">الكمية:</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 border border-gray-400 rounded" required>
            </div>
            <div class="mb-4">
                <label for="unit_price" class="block text-sm font-bold mb-2">سعر الوحدة:</label>
                <input type="number" id="unit_price" name="unit_price" class="block w-full p-2 border border-gray-400 rounded" required>
            </div>
            <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/مخزون.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_مخزون.php';
                        } else {
                            alert('Error creating new stock');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** This code assumes that you have a database connection established in `../config/db.php` and a backend PHP file `../backend/مخزون.php` that handles the form submission and database insertion. You will need to modify the code to fit your specific database schema and backend logic.