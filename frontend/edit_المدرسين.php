**edit_المدرسين.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get the ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/المدرسين.php?id=' . $id;
$record = json_decode(file_get_contents($url), true);

// Check if record exists
if (empty($record)) {
    echo 'Record not found';
    exit;
}

// Update form fields with existing record details
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المدرسين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-lg shadow-md">
        <h2 class="text-lg font-bold text-slate-900 mb-4">تعديل المدرسين</h2>
        <form id="edit-form" class="space-y-4">
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full md:w-1/2 px-3 mb-6 md:mb-0">
                    <label for="name" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">الاسم</label>
                    <input type="text" id="name" name="name" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?= $record['name'] ?>">
                </div>
                <div class="w-full md:w-1/2 px-3">
                    <label for="email" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">البريد الالكتروني</label>
                    <input type="email" id="email" name="email" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?= $record['email'] ?>">
                </div>
            </div>
            <div class="flex flex-wrap -mx-3 mb-6">
                <div class="w-full px-3">
                    <label for="phone" class="block uppercase tracking-wide text-gray-700 text-xs font-bold mb-2">رقم الهاتف</label>
                    <input type="tel" id="phone" name="phone" class="appearance-none block w-full bg-gray-200 text-gray-700 border border-gray-200 rounded py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500" value="<?= $record['phone'] ?>">
                </div>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/المدرسين.php',
                    data: formData,
                    success: function(response) {
                        window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr, status, error);
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/المدرسين.php**

<?php
// Check if PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get the ID from URL
    $id = $_GET['id'];

    // Update record
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update database
    // ...

    // Return success message
    echo json_encode(['message' => 'Record updated successfully']);
    exit;
}

// Check if GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get the ID from URL
    $id = $_GET['id'];

    // Fetch existing record details
    // ...

    // Return record details
    echo json_encode($record);
    exit;
}