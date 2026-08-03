**edit_مرضى.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get record ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = "
    $(document).ready(function() {
        $.get('../backend/مرضى.php?id=" . $id . "')
            .done(function(data) {
                $('#name').val(data.name);
                $('#age').val(data.age);
                $('#disease').val(data.disease);
            })
            .fail(function() {
                alert('Error fetching record details');
            });
    });
";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit مرضى</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4 text-emerald-600">Edit مرضى</h1>
        <form id="edit-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
                <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="age" class="block text-gray-700 text-sm font-bold mb-2">Age:</label>
                <input type="number" id="age" name="age" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="disease" class="block text-gray-700 text-sm font-bold mb-2">Disease:</label>
                <input type="text" id="disease" name="disease" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update</button>
        </form>
    </div>

    <script>
        <?= $js; ?>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/مرضى.php',
                    data: $(this).serialize(),
                    success: function(data) {
                        if (data.success) {
                            window.location.href = 'list_مرضى.php';
                        } else {
                            alert('Error updating record');
                        }
                    },
                    error: function() {
                        alert('Error updating record');
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/مرضى.php**

<?php
// Check if record ID is set
if (!isset($_GET['id'])) {
    header('Location: list_مرضى.php');
    exit;
}

// Get record ID
$id = $_GET['id'];

// Fetch existing record details
$record = get_record($id);

// Update record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    update_record($id, $data);
    echo json_encode(['success' => true]);
} else {
    echo json_encode($record);
}

// Helper functions
function get_record($id) {
    // Implement database query to fetch record details
    // For demonstration purposes, assume record exists
    return ['id' => $id, 'name' => 'John Doe', 'age' => 30, 'disease' => 'Cancer'];
}

function update_record($id, $data) {
    // Implement database query to update record
    // For demonstration purposes, assume update is successful
    echo 'Record updated successfully';
}
?>