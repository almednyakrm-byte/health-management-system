**create_أدوية.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 mt-6">
    <div class="bg-white rounded shadow-md p-4">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة أدوية جديدة</h2>
        <form id="create-medicine-form" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم الدواء</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" placeholder="اسم الدواء">
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">وصف الدواء</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" placeholder="وصف الدواء"></textarea>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700">سعر الدواء</label>
                <input type="number" id="price" name="price" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" placeholder="سعر الدواء">
            </div>
            <div>
                <label for="quantity" class="block text-sm font-medium text-gray-700">كمية الدواء</label>
                <input type="number" id="quantity" name="quantity" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" placeholder="كمية الدواء">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">حفظ</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-medicine-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/أدوية.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_أدوية.php';
                    } else {
                        alert('Error: ' + response);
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


**backend/أدوية.php**

<?php
// Check if form data is submitted
if (isset($_POST['name']) && isset($_POST['description']) && isset($_POST['price']) && isset($_POST['quantity'])) {
    // Connect to database
    $conn = mysqli_connect('localhost', 'username', 'password', 'database');
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    // Insert data into database
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);

    $query = "INSERT INTO medicines (name, description, price, quantity) VALUES ('$name', '$description', '$price', '$quantity')";
    if (mysqli_query($conn, $query)) {
        echo 'success';
    } else {
        echo 'Error: ' . mysqli_error($conn);
    }

    // Close database connection
    mysqli_close($conn);
} else {
    echo 'Error: No form data submitted';
}
?>