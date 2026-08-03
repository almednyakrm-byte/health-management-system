<?php
// Session validation
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Include database connection
require_once '../backend/db.php';

// Check if id exists
$query = "SELECT * FROM إحصائيات WHERE id = '$id'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) == 0) {
    header('Location: list_إحصائيات.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل إحصائيات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="max-w-5xl mx-auto p-4 mt-10 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-emerald-600 mb-4">تعديل إحصائيات</h2>
        <form id="edit-form">
            <div class="grid grid-cols-1 gap-4">
                <!-- Form fields will be populated by JavaScript -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">الاسم</label>
                    <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600">
                </div>
                <div class="mb-4">
                    <label for="value" class="block text-sm font-medium text-gray-700">القيمة</label>
                    <input type="number" id="value" name="value" class="block w-full p-2 pl-10 text-sm text-gray-700 border border-gray-200 rounded-lg focus:ring-emerald-600 focus:border-emerald-600">
                </div>
                <button type="submit" class="py-2 px-4 bg-emerald-600 text-white rounded-lg hover:bg-teal-500">تعديل</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            // Fetch existing record details
            $.ajax({
                type: 'GET',
                url: '../backend/إحصائيات.php?id=<?php echo $id; ?>',
                dataType: 'json',
                success: function(data) {
                    // Populate form fields
                    $('#name').val(data.name);
                    $('#value').val(data.value);
                }
            });

            // Submit form using AJAX
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/إحصائيات.php',
                    data: {
                        id: <?php echo $id; ?>,
                        name: $('#name').val(),
                        value: $('#value').val()
                    },
                    success: function() {
                        window.location.href = 'list_إحصائيات.php';
                    }
                });
            });
        });
    </script>
</body>
</html>