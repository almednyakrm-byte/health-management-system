**list_تحليلات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحليلات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .bg-emerald-600 {
            background-color: #008E77;
        }
        .text-teal-500 {
            color: #0097A7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <header class="bg-emerald-600 p-4 mb-4">
            <nav class="flex justify-between">
                <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
                <div class="flex items-center">
                    <span class="text-teal-500 mr-2">مرحباً, <?= $_SESSION['username'] ?></span>
                    <a href="logout.php" class="text-white hover:text-teal-500">تسجيل خروج</a>
                </div>
            </nav>
        </header>
        <main class="bg-white p-4 rounded shadow-md">
            <h2 class="text-lg font-bold mb-4">قائمة التحليلات</h2>
            <button class="bg-emerald-600 hover:bg-teal-500 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_تحليلات.php'">إضافة جديد</button>
            <div class="flex justify-between mb-4">
                <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-600" placeholder="بحث...">
                <button class="bg-emerald-600 hover:bg-teal-500 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
            </div>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr>
                        <th class="border border-gray-400 p-2">الاسم</th>
                        <th class="border border-gray-400 p-2">العمل</th>
                        <th class="border border-gray-400 p-2">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $records = json_decode(file_get_contents('../backend/تحليلات.php'), true);
                    foreach ($records as $record) {
                        ?>
                        <tr>
                            <td class="border border-gray-400 p-2"><?= $record['name'] ?></td>
                            <td class="border border-gray-400 p-2"><?= $record['job'] ?></td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_تحليلات.php?id=<?= $record['id'] ?>" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </main>
    </div>

    <script>
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetch('../backend/تحليلات.php?search=' + search)
                .then(response => response.json())
                .then(data => {
                    const records = document.getElementById('records');
                    records.innerHTML = '';
                    data.forEach(record => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td class="border border-gray-400 p-2">${record.name}</td>
                            <td class="border border-gray-400 p-2">${record.job}</td>
                            <td class="border border-gray-400 p-2">
                                <a href="edit_تحليلات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        records.appendChild(row);
                    });
                });
        }

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                fetch('../backend/تحليلات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف السجل بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                });
            }
        }
    </script>
</body>
</html>

**backend/تحليلات.php**

<?php
// Fetch records from database
$records = array(
    array('id' => 1, 'name' => 'سجل 1', 'job' => 'وظيفة 1'),
    array('id' => 2, 'name' => 'سجل 2', 'job' => 'وظيفة 2'),
    array('id' => 3, 'name' => 'سجل 3', 'job' => 'وظيفة 3')
);

// Search functionality
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $records = array_filter($records, function($record) use ($search) {
        return strpos($record['name'], $search) !== false || strpos($record['job'], $search) !== false;
    });
}

// Delete record
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $records = array_filter($records, function($record) use ($id) {
        return $record['id'] !== $id;
    });
}

// Output records as JSON
header('Content-Type: application/json');
echo json_encode($records);