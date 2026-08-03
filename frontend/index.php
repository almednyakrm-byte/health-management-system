<?php
session_start();

// Check if user is authenticated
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
    <title>نظام إدارة الصحة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex flex-col h-screen">
        <header class="bg-emerald-600 text-white p-4">
            <h1 class="text-3xl font-bold">نظام إدارة الصحة</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </header>
        <main class="flex-1 p-4">
            <div class="glassmorphism-card p-4 mb-4">
                <h2 class="text-2xl font-bold">مرحباً بكم</h2>
                <p>نظام إدارة الصحة يتيح لك إدارة المرضى والمرفق والإحصائيات بسهولة.</p>
            </div>
            <div class="glassmorphism-card p-4 mb-4">
                <h2 class="text-2xl font-bold">إحصائيات عامة</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">عدد المرضى</h3>
                        <p id="patient-count"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">عدد المرفق</h3>
                        <p id="facility-count"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">عدد الإحصائيات</h3>
                        <p id="stat-count"></p>
                    </div>
                </div>
            </div>
            <div class="glassmorphism-card p-4 mb-4">
                <h2 class="text-2xl font-bold">روابط سريعة</h2>
                <ul class="list-none p-0 m-0">
                    <li class="mb-2"><a href="patients.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">مرضى</a></li>
                    <li class="mb-2"><a href="facilities.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">مرفق</a></li>
                    <li class="mb-2"><a href="stats.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">إحصائيات</a></li>
                    <li class="mb-2"><a href="medicines.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">أدوية</a></li>
                </ul>
            </div>
        </main>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('patient-count').innerText = data.patientCount;
                document.getElementById('facility-count').innerText = data.facilityCount;
                document.getElementById('stat-count').innerText = data.statCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


Please note that you need to replace `/api/stats` with the actual API endpoint that returns the stats data. Also, you need to create a PHP file (e.g. `api.php`) that handles the API request and returns the stats data in JSON format.


<?php
header('Content-Type: application/json');

// Replace with your database query or data source
$data = array(
    'patientCount' => 100,
    'facilityCount' => 50,
    'statCount' => 200
);

echo json_encode($data);
?>


This is a basic example and you should adjust it according to your needs.