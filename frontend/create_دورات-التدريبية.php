<?php
// Session validation
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Module slug
$mod_slug = 'دورات-التدريبية';

// Page title
$page_title = 'Create دورات التدريبية';
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-slate-900 text-indigo-500">
    <div class="container mx-auto p-4 pt-6 mt-10 bg-slate-800 rounded-lg shadow-lg">
        <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>
        <form id="create-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium mb-2">Title</label>
                <input type="text" id="title" name="title" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">Description</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"></textarea>
            </div>
            <div class="mb-4">
                <label for="start_date" class="block text-sm font-medium mb-2">Start Date</label>
                <input type="date" id="start_date" name="start_date" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="end_date" class="block text-sm font-medium mb-2">End Date</label>
                <input type="date" id="end_date" name="end_date" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="mb-4">
                <label for="trainer" class="block text-sm font-medium mb-2">Trainer</label>
                <input type="text" id="trainer" name="trainer" class="block w-full p-2 pl-10 text-sm text-indigo-500 bg-slate-700 border border-indigo-500 rounded-lg focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <button type="submit" class="w-full px-4 py-2 text-sm text-indigo-500 bg-indigo-500 rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">Create</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/<?= $mod_slug ?>.php',
                    data: $(this).serialize(),
                    success: function() {
                        window.location.href = 'list_<?= $mod_slug ?>.php';
                    }
                });
            });
        });
    </script>
</body>
</html>