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
    <title>نظام إدارة التسويق عبر الإنترنت</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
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
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold text-emerald-600">نظام إدارة التسويق عبر الإنترنت</h1>
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">مرحباً <?= $_SESSION['username'] ?></h2>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">نشرات</h3>
                    <p id="stats-news"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">مشاريع</h3>
                    <p id="stats-projects"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold text-emerald-600">مبيعات</h3>
                    <p id="stats-sales"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold text-emerald-600">روابط سريعة</h2>
            <ul class="list-none p-0 mb-0">
                <li class="mb-2"><a href="news.php" class="text-emerald-600 hover:text-teal-500">إدارة نشرات</a></li>
                <li class="mb-2"><a href="projects.php" class="text-emerald-600 hover:text-teal-500">إدارة مشاريع</a></li>
                <li class="mb-2"><a href="sales.php" class="text-emerald-600 hover:text-teal-500">دعم مبيعات</a></li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios@0.21.1/dist/axios.min.js"></script>
    <script>
        axios.get('api/stats.php')
            .then(response => {
                document.getElementById('stats-news').innerText = response.data.news;
                document.getElementById('stats-projects').innerText = response.data.projects;
                document.getElementById('stats-sales').innerText = response.data.sales;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. It also uses a glassmorphism card layout with a specific color palette and includes a dynamic stats grid that fetches data from the backend via an API call.

Please note that you need to replace `api/stats.php` with the actual URL of your backend API endpoint that returns the stats data. Also, you need to create a `logout.php` file to handle the logout functionality.

You can adjust the layout and design as per your requirements.