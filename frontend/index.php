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
    <title>نظام إدارة دورات تدريبية</title>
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
<body class="bg-slate-900 text-white">
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-24">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-3xl font-bold">نظام إدارة دورات تدريبية</h1>
            <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">مرحباً بكم</h2>
            <p>نظام إدارة دورات تدريبية</p>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">دورات التدريبية</h3>
                    <p id="courses-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">المدرسين</h3>
                    <p id="instructors-count"></p>
                </div>
                <div class="bg-slate-800 rounded p-4">
                    <h3 class="text-lg font-bold mb-2">المشاركين</h3>
                    <p id="participants-count"></p>
                </div>
            </div>
        </div>
        <div class="glassmorphism-card p-4 mb-4">
            <h2 class="text-2xl font-bold mb-2">روابط سريعة</h2>
            <ul class="list-none mb-0">
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">دورات التدريبية</a></li>
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">المدرسين</a></li>
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">المشاركين</a></li>
                <li class="mb-2"><a href="#" class="text-white hover:text-indigo-500">التقويمات</a></li>
            </ul>
        </div>
    </div>

    <script>
        // Fetch stats dynamically via Javascript API calls from the backend files
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('courses-count').textContent = data.coursesCount;
                document.getElementById('instructors-count').textContent = data.instructorsCount;
                document.getElementById('participants-count').textContent = data.participantsCount;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code uses Tailwind CSS for styling and includes a session check to redirect to the login page if the user is not authenticated. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules. The stats are fetched dynamically via a Javascript API call from the backend files.

Please note that you need to replace the `/api/stats` URL with the actual URL of your backend API endpoint that returns the stats data. Also, you need to create the `logout.php` file to handle the logout functionality.

You can customize the color palette by modifying the `bg-slate-900` and `text-white` classes to use the specific colors you want.