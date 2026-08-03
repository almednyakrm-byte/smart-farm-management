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
    <title>تطبيق إدارة المزارع والزراعة الذكية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="flex flex-col h-screen">
        <div class="bg-emerald-600 text-white p-4">
            <h1 class="text-3xl font-bold">تطبيق إدارة المزارع والزراعة الذكية</h1>
        </div>
        <div class="flex-1 p-4">
            <div class="glassmorphism-card p-4">
                <h2 class="text-2xl font-bold">مرحباً <?= $_SESSION['username'] ?></h2>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
            <div class="glassmorphism-card p-4 mt-4">
                <h2 class="text-2xl font-bold">إحصائيات عامة</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">عدد المزارع</h3>
                        <p id="farm-count"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">عدد الزراعين</h3>
                        <p id="farmer-count"></p>
                    </div>
                    <div class="bg-white rounded-lg shadow-md p-4">
                        <h3 class="text-lg font-bold">إجمالي الإنتاج</h3>
                        <p id="production-total"></p>
                    </div>
                </div>
            </div>
            <div class="glassmorphism-card p-4 mt-4">
                <h2 class="text-2xl font-bold">روابط سريعة</h2>
                <ul class="list-none p-0 m-0">
                    <li class="py-2">
                        <a href="farmers.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">الزراعون</a>
                    </li>
                    <li class="py-2">
                        <a href="farms.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المزارع</a>
                    </li>
                    <li class="py-2">
                        <a href="products.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">المنتجات الزراعية</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        fetch('api/stats.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('farm-count').innerText = data.farm_count;
                document.getElementById('farmer-count').innerText = data.farmer_count;
                document.getElementById('production-total').innerText = data.production_total;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a JavaScript API call to `api/stats.php`. The color palette used is emerald-600 and teal-500.