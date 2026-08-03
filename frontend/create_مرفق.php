**create_مرفق.php**

<?php
// Session validation
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
?>

<div class="container mx-auto p-4 pt-6 mt-6">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة مرفق جديد</h2>
        <form id="create-form" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="name">اسم المرفق</label>
                    <input class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="name" type="text" placeholder="اسم المرفق">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="description">وصف المرفق</label>
                    <textarea class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="description" rows="4" placeholder="وصف المرفق"></textarea>
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="category">فئة المرفق</label>
                    <select class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="category">
                        <option value="">اختر فئة</option>
                        <!-- Add options here -->
                    </select>
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2" for="status">حالة المرفق</label>
                    <select class="appearance-none block w-full bg-white text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" id="status">
                        <option value="">اختر حالة</option>
                        <!-- Add options here -->
                    </select>
                </div>
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/مرفق.php',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_مرفق.php';
                    } else {
                        alert('Error: ' + response.error);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**مرفق.php (backend)**

<?php
// Database connection
include 'db.php';

// Check if form data is sent
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['category']) && isset($_POST['status'])) {
    // Prepare SQL query
    $sql = "INSERT INTO مرفق (name, description, category, status) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $_POST['name'], $_POST['description'], $_POST['category'], $_POST['status']);
    // Execute query
    if ($stmt->execute()) {
        $response = array('success' => true);
    } else {
        $response = array('success' => false, 'error' => 'Error inserting data');
    }
    // Close statement and connection
    $stmt->close();
    $conn->close();
    // Output response
    echo json_encode($response);
} else {
    // Output error
    echo json_encode(array('success' => false, 'error' => 'Invalid form data'));
}
?>


Note: This code assumes you have a `db.php` file that establishes a database connection and a `header.php` and `footer.php` files that include the HTML header and footer respectively. You will need to modify the code to fit your specific database schema and requirements.