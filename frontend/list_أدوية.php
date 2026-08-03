<?php
// Session validation
session_start();
if (!isset($_SESSION['authenticated'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أدوية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="h-screen bg-gray-100">
    <header class="bg-emerald-600 text-white p-4 flex justify-between">
        <a href="index.php" class="text-lg font-bold">الرئيسية</a>
        <div class="flex items-center">
            <span class="mr-2"><?= $_SESSION['username'] ?></span>
            <a href="logout.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تسجيل الخروج</a>
        </div>
    </header>
    <main class="p-4">
        <h1 class="text-2xl font-bold mb-4">أدوية</h1>
        <div class="flex justify-between mb-4">
            <a href="create_أدوية.php" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
            <input type="search" id="search" class="px-4 py-2 border border-gray-300 rounded" placeholder="بحث...">
        </div>
        <table id="records" class="w-full table-auto border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border border-gray-300">الاسم</th>
                    <th class="px-4 py-2 border border-gray-300">الوصف</th>
                    <th class="px-4 py-2 border border-gray-300">العمليات</th>
                </tr>
            </thead>
            <tbody id="records-body">
                <!-- Records will be fetched and displayed here -->
            </tbody>
        </table>
    </main>

    <script>
        // Fetch records from backend
        fetch('../backend/أدوية.php')
            .then(response => response.json())
            .then(data => {
                const recordsBody = document.getElementById('records-body');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2 border border-gray-300">${record.name}</td>
                        <td class="px-4 py-2 border border-gray-300">${record.description}</td>
                        <td class="px-4 py-2 border border-gray-300">
                            <a href="edit_أدوية.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-700">تعديل</a>
                            <button class="text-teal-500 hover:text-teal-700" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    recordsBody.appendChild(row);
                });
            });

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/أدوية.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove the deleted record from the table
                    const recordsBody = document.getElementById('records-body');
                    const rows = recordsBody.children;
                    for (let i = 0; i < rows.length; i++) {
                        const row = rows[i];
                        const cells = row.children;
                        const idCell = cells[2].children[1];
                        if (idCell.onclick.toString().includes(`deleteRecord(${id})`)) {
                            recordsBody.removeChild(row);
                            break;
                        }
                    }
                } else {
                    console.error('Error deleting record:', data.error);
                }
            });
        }

        // Search records
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const rows = document.getElementById('records-body').children;
            for (let i = 0; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.children;
                const nameCell = cells[0].textContent.toLowerCase();
                const descriptionCell = cells[1].textContent.toLowerCase();
                if (nameCell.includes(searchValue) || descriptionCell.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    </script>
</body>
</html>