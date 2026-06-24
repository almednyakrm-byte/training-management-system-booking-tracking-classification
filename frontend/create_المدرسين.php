<?php
// Start session
session_start();

// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include '../backend/db.php';

// Get module slug
$mod_slug = 'المدرسين';

// Get current user's role
$user_role = $_SESSION['role'];

// Check if user has permission to create new records
if ($user_role != 'admin' && $user_role != 'moderator') {
    header('Location: list_' . $mod_slug . '.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء مدرس</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 mt-10 bg-slate-800 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold mb-4">إنشاء مدرس</h1>
        <form id="create-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium">اسم المدرس</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="mb-4">
                <label for="subject" class="block text-sm font-medium">المادة</label>
                <select id="subject" name="subject" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    <option value="">اختر مادة</option>
                    <option value="رياضيات">رياضيات</option>
                    <option value="علوم">علوم</option>
                    <option value="لغة عربية">لغة عربية</option>
                </select>
            </div>
            <button type="submit" class="w-full p-2 pl-5 pr-5 bg-indigo-500 text-gray-100 text-lg rounded-lg focus:border-4 border-indigo-300">إنشاء</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/المدرسين.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_المدرسين.php';
                    }
                });
            });
        });
    </script>
</body>
</html>