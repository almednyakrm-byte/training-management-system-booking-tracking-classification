**edit_دورات-التدريبية.php**

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('../backend/دورات-التدريبية.php?id=' . $id), true);

?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل دورة تدريبية</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            direction: rtl;
        }
        .bg-slate-900 {
            background-color: #1a1d23;
        }
        .text-indigo-500 {
            color: #6b6ecf;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl text-indigo-500 mb-4">تعديل دورة تدريبية</h1>
        <form id="edit-form">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-300">اسم الدورة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 border border-gray-600 rounded-md" value="<?php echo $existingRecord['name']; ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-300">وصف الدورة</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 border border-gray-600 rounded-md"><?php echo $existingRecord['description']; ?></textarea>
            </div>
            <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">حفظ التعديلات</button>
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
                    url: '../backend/دورات-التدريبية.php',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = 'list_دورات-التدريبية.php';
                        } else {
                            alert('Error: ' + response.message);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/دورات-التدريبية.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('data.json'), true);
foreach ($existingRecord as $record) {
    if ($record['id'] == $id) {
        break;
    }
}

// Output existing record details as JSON
echo json_encode($record);


**data.json**
json
[
    {
        "id": 1,
        "name": "دورة تدريبية الأولى",
        "description": "وصف الدورة الأولى"
    },
    {
        "id": 2,
        "name": "دورة تدريبية الثانية",
        "description": "وصف الدورة الثانية"
    }
]


Note: Replace `data.json` with your actual database or data storage. This example uses a hardcoded JSON file for simplicity.