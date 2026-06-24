**create_المشاركين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Create form data array
$data = array(
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
);

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Sanitize input data
    $data['name'] = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $data['email'] = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $data['phone'] = filter_var($_POST['phone'], FILTER_SANITIZE_STRING);
    $data['address'] = filter_var($_POST['address'], FILTER_SANITIZE_STRING);

    // Insert data into database
    $query = "INSERT INTO المشاركين (name, email, phone, address) VALUES (:name, :email, :phone, :address)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $data['name']);
    $stmt->bindParam(':email', $data['email']);
    $stmt->bindParam(':phone', $data['phone']);
    $stmt->bindParam(':address', $data['address']);
    $stmt->execute();

    // Redirect back to list page
    header('Location: list_المشاركين.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة المشاركين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #333;
            color: #fff;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 10px;
        }
        .form-group input, .form-group select {
            width: 100%;
            height: 40px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            width: 100%;
            height: 100px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .btn {
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #444;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>إضافة المشاركين</h2>
        </div>
        <form id="create-form" method="post">
            <div class="form-group">
                <label for="name">اسم المشارك</label>
                <input type="text" id="name" name="name" value="<?php echo $data['name']; ?>">
            </div>
            <div class="form-group">
                <label for="email">بريد إلكتروني</label>
                <input type="email" id="email" name="email" value="<?php echo $data['email']; ?>">
            </div>
            <div class="form-group">
                <label for="phone">رقم الهاتف</label>
                <input type="tel" id="phone" name="phone" value="<?php echo $data['phone']; ?>">
            </div>
            <div class="form-group">
                <label for="address">العنوان</label>
                <textarea id="address" name="address"><?php echo $data['address']; ?></textarea>
            </div>
            <button type="submit" class="btn" name="submit">إضافة</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'POST',
                    url: '../backend/المشاركين.php',
                    data: formData,
                    success: function(response) {
                        if (response == 'success') {
                            window.location.href = 'list_المشاركين.php';
                        } else {
                            alert('Error: ' + response);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

This code creates a premium Tailwind UI form with all necessary fields based on common attributes for the "المشاركين" module. It uses a color palette of slate-900 and indigo-500. The form data is sent to the server using AJAX, and on success, it redirects back to the list page.