**create_إحصائيات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Create a new record
if (isset($_POST['submit'])) {
    $data = array(
        'field1' => $_POST['field1'],
        'field2' => $_POST['field2'],
        'field3' => $_POST['field3'],
        // Add more fields as needed
    );

    // Insert data into database
    $query = "INSERT INTO `إحصائيات` (`field1`, `field2`, `field3`) VALUES (:field1, :field2, :field3)";
    $stmt = $pdo->prepare($query);
    $stmt->execute($data);

    // Redirect back to list page
    header('Location: list_إحصائيات.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة إحصائيات جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة إحصائيات جديدة</h2>
        <form id="create-form" class="space-y-4" method="POST">
            <div>
                <label for="field1" class="block text-sm font-medium text-gray-700">Field 1</label>
                <input type="text" id="field1" name="field1" class="block w-full px-3 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
            </div>
            <div>
                <label for="field2" class="block text-sm font-medium text-gray-700">Field 2</label>
                <input type="text" id="field2" name="field2" class="block w-full px-3 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
            </div>
            <div>
                <label for="field3" class="block text-sm font-medium text-gray-700">Field 3</label>
                <input type="text" id="field3" name="field3" class="block w-full px-3 py-2 text-gray-700 border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500">
            </div>
            <button type="submit" name="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">حفظ</button>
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
                    url: '../backend/إحصائيات.php',
                    data: formData,
                    success: function(response) {
                        if (response == 'success') {
                            window.location.href = 'list_إحصائيات.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/إحصائيات.php**

<?php
// Include database connection
require_once '../config/database.php';

// Check if data was sent
if (isset($_POST['field1']) && isset($_POST['field2']) && isset($_POST['field3'])) {
    // Insert data into database
    $query = "INSERT INTO `إحصائيات` (`field1`, `field2`, `field3`) VALUES (:field1, :field2, :field3)";
    $stmt = $pdo->prepare($query);
    $stmt->execute(array(
        ':field1' => $_POST['field1'],
        ':field2' => $_POST['field2'],
        ':field3' => $_POST['field3'],
    ));

    // Return success message
    echo 'success';
} else {
    // Return error message
    echo 'Error: Invalid data';
}
?>