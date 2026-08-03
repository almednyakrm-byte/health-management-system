**edit_أدوية.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/أدوية.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found';
    exit;
}

// Set page title and mod slug
$pageTitle = 'Edit ' . $existingRecord['name'];
$modSlug = 'أدوية';

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12">
    <h1 class="text-3xl font-bold mb-4"><?= $pageTitle ?></h1>

    <form id="edit-form" class="bg-white rounded shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label class="block text-sm font-medium mb-2" for="name">Name</label>
                <input id="name" type="text" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" value="<?= $existingRecord['name'] ?>">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" for="description">Description</label>
                <textarea id="description" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" rows="4"><?= $existingRecord['description'] ?></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" for="price">Price</label>
                <input id="price" type="number" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" value="<?= $existingRecord['price'] ?>">
            </div>
            <div>
                <label class="block text-sm font-medium mb-2" for="stock">Stock</label>
                <input id="stock" type="number" class="block w-full p-2 text-sm text-gray-700 border border-gray-300 rounded-md focus:ring-emerald-600 focus:border-emerald-600" value="<?= $existingRecord['stock'] ?>">
            </div>
        </div>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md focus:ring-teal-500 focus:border-teal-500">Update</button>
    </form>
</div>

<script>
    // Populate form fields
    const form = document.getElementById('edit-form');
    const nameInput = document.getElementById('name');
    const descriptionInput = document.getElementById('description');
    const priceInput = document.getElementById('price');
    const stockInput = document.getElementById('stock');

    nameInput.value = '<?= $existingRecord['name'] ?>';
    descriptionInput.value = '<?= $existingRecord['description'] ?>';
    priceInput.value = '<?= $existingRecord['price'] ?>';
    stockInput.value = '<?= $existingRecord['stock'] ?>';

    // Handle form submission
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        fetch('../backend/أدوية.php', {
            method: 'PUT',
            body: formData,
        })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                window.location.href = 'list_<?= $modSlug ?>.php';
            } else {
                console.error(data.error);
            }
        })
        .catch((error) => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/أدوية.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    http_response_code(400);
    echo 'Invalid request';
    exit;
}

// Get id
$id = $_GET['id'];

// Check if id is numeric
if (!is_numeric($id)) {
    http_response_code(400);
    echo 'Invalid request';
    exit;
}

// Fetch existing record details
$existingRecord = get_record($id);

// Output JSON response
echo json_encode($existingRecord);

function get_record($id) {
    // Database connection code here
    // ...
    // Return record details
    return array(
        'id' => $id,
        'name' => 'Existing Record Name',
        'description' => 'Existing Record Description',
        'price' => 10.99,
        'stock' => 100,
    );
}
?>