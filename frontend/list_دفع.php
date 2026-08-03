**list_دفع.php**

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
    <title>دفع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"] {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar input[type="search"]:focus {
            outline: none;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.25);
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-teal-500">مرحباً, <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-emerald-600 mb-4">دفع</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded mb-4" onclick="location.href='create_دفع.php'">إضافة جديد</button>
        <div class="search-bar">
            <input type="search" id="search-input" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم</th>
                    <th>وصف</th>
                    <th>تاريخ</th>
                    <th>حالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="records-table">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td><?php echo $record['اسم']; ?></td>
                        <td><?php echo $record['وصف']; ?></td>
                        <td><?php echo $record['تاريخ']; ?></td>
                        <td><?php echo $record['حالة']; ?></td>
                        <td>
                            <a href="edit_دفع.php?id=<?php echo $record['id']; ?>" class="text-emerald-600 hover:text-emerald-900">تعديل</a>
                            <button class="text-red-600 hover:text-red-900" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function searchRecords() {
            const searchInput = document.getElementById('search-input');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/دفع.php?search=' + searchQuery)
                    .then(response => response.json())
                    .then(data => {
                        const recordsTable = document.getElementById('records-table');
                        recordsTable.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${record['اسم']}</td>
                                <td>${record['وصف']}</td>
                                <td>${record['تاريخ']}</td>
                                <td>${record['حالة']}</td>
                                <td>
                                    <a href="edit_دفع.php?id=${record['id']}" class="text-emerald-600 hover:text-emerald-900">تعديل</a>
                                    <button class="text-red-600 hover:text-red-900" onclick="deleteRecord(${record['id']})">حذف</button>
                                </td>
                            `;
                            recordsTable.appendChild(row);
                        });
                    });
            } else {
                fetch('../backend/دفع.php')
                    .then(response => response.json())
                    .then(data => {
                        const recordsTable = document.getElementById('records-table');
                        recordsTable.innerHTML = '';
                        data.forEach(record => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${record['اسم']}</td>
                                <td>${record['وصف']}</td>
                                <td>${record['تاريخ']}</td>
                                <td>${record['حالة']}</td>
                                <td>
                                    <a href="edit_دفع.php?id=${record['id']}" class="text-emerald-600 hover:text-emerald-900">تعديل</a>
                                    <button class="text-red-600 hover:text-red-900" onclick="deleteRecord(${record['id']})">حذف</button>
                                </td>
                            `;
                            recordsTable.appendChild(row);
                        });
                    });
            }
        }

        function deleteRecord(id) {
            if (confirm('هل تريد حذف هذا السجل؟')) {
                fetch('../backend/دفع.php', {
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
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                })
                .catch(error => console.error(error));
            }
        }
    </script>

    <script>
        function fetchRecords() {
            return fetch('../backend/دفع.php')
                .then(response => response.json())
                .then(data => data);
        }
    </script>
</body>
</html>


**backend/دفع.php**

<?php
// Fetch records from database
$records = array();
$records[] = array(
    'id' => 1,
    'اسم' => 'سجل 1',
    'وصف' => 'وصف سجل 1',
    'تاريخ' => '2022-01-01',
    'حالة' => 'مفعل'
);
$records[] = array(
    'id' => 2,
    'اسم' => 'سجل 2',
    'وصف' => 'وصف سجل 2',
    'تاريخ' => '2022-01-15',
    'حالة' => 'مفعل'
);
$records[] = array(
    'id' => 3,
    'اسم' => 'سجل 3',
    'وصف' => 'وصف سجل 3',
    'تاريخ' => '2022-02-01',
    'حالة' => 'مفعل'
);

// Search functionality
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $records = array_filter($records, function($record) use ($searchQuery) {
        return strpos($record['اسم'], $searchQuery) !== false || strpos($record['وصف'], $searchQuery) !== false;
    });
}

// Output records
header('Content-Type: application/json');
echo json_encode($records);


Note: This is a basic implementation and you should replace the backend code with your actual database logic. Also, this code assumes that you have a `create_دفع.php` and `edit_دفع.php` files that handle the creation and editing of records respectively.