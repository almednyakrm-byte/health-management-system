**create_مواعيد.php**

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

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);

    if (!empty($name) && !empty($description) && !empty($date) && !empty($time)) {
        // Insert data into database
        $sql = "INSERT INTO مواعيد (name, description, date, time) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $description, $date, $time);
        $stmt->execute();

        // Redirect back to list page
        header('Location: list_مواعيد.php');
        exit;
    } else {
        $error = 'Please fill in all fields';
    }
}

// Include header
require_once '../includes/header.php';

// Include premium Tailwind UI form
?>

<div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
    <h2 class="text-lg font-bold text-emerald-600 mb-4">Create New مواعيد</h2>
    <form id="create-form" method="post">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-gray-700 border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 mt-1 text-gray-700 border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required></textarea>
        </div>
        <div class="mb-4">
            <label for="date" class="block text-sm font-medium text-gray-700">Date:</label>
            <input type="date" id="date" name="date" class="block w-full p-2 mt-1 text-gray-700 border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <div class="mb-4">
            <label for="time" class="block text-sm font-medium text-gray-700">Time:</label>
            <input type="time" id="time" name="time" class="block w-full p-2 mt-1 text-gray-700 border-gray-300 rounded-lg focus:ring-emerald-600 focus:border-emerald-600" required>
        </div>
        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg">Create</button>
    </form>
    <?php if (isset($error)) : ?>
        <p class="text-red-600 mt-2"><?= $error ?></p>
    <?php endif; ?>
</div>

<?php
// Include footer
require_once '../includes/footer.php';
?>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/مواعيد.php',
                data: $(this).serialize(),
                success: function(response) {
                    window.location.href = 'list_مواعيد.php';
                }
            });
        });
    });
</script>


**Note:** This code assumes that you have already set up a database connection and a backend script (`../backend/مواعيد.php`) to handle the form submission. You will need to modify the code to match your specific database schema and backend implementation. Additionally, this code uses the jQuery library for AJAX requests, so make sure to include it in your project.