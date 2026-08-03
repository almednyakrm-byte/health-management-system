**edit_دفع.php**

<?php
session_start();

// Validate session
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$url = '../backend/دفع.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Set page title
$page_title = 'Edit دفع';

// Include header
include 'header.php';

?>

<div class="container mx-auto p-4 pt-6">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <form id="edit-daf" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['name'] ?>">
        </div>

        <div class="mb-4">
            <label for="amount" class="block text-gray-700 text-sm font-bold mb-2">Amount:</label>
            <input type="number" id="amount" name="amount" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="<?= $data['amount'] ?>">
        </div>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Update</button>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/دفع.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('amount').value = data.amount;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-daf').addEventListener('submit', (e) => {
        e.preventDefault();

        // Create AJAX PUT request
        const formData = new FormData(document.getElementById('edit-daf'));
        fetch('../backend/دفع.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to list page
                    window.location.href = 'list_دفع.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/دفع.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID not set']);
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID exists
if (!isset($_SESSION['dafa'][$id])) {
    echo json_encode(['error' => 'Record not found']);
    exit;
}

// Get existing record details
$data = $_SESSION['dafa'][$id];

// Check if request method is PUT
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get form data
    $formData = $_POST;

    // Update record
    $data['name'] = $formData['name'];
    $data['amount'] = $formData['amount'];

    // Save updated record
    $_SESSION['dafa'][$id] = $data;

    // Return success response
    echo json_encode(['success' => true]);
} else {
    // Return existing record details
    echo json_encode($data);
}
?>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css">
</head>
<body>
    <header class="bg-teal-500 text-white p-4">
        <nav class="container mx-auto flex justify-between">
            <h1 class="text-3xl font-bold">Dafa</h1>
            <ul class="flex items-center">
                <li><a href="list_دفع.php" class="text-white hover:text-gray-200">List</a></li>
                <li><a href="add_دفع.php" class="text-white hover:text-gray-200">Add</a></li>
                <li><a href="logout.php" class="text-white hover:text-gray-200">Logout</a></li>
            </ul>
        </nav>
    </header>
    <?= $content ?>
</body>
</html>


**footer.php**

<footer class="bg-gray-200 text-gray-600 p-4">
    <p>&copy; 2023 Dafa</p>
</footer>