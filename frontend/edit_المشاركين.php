**edit_المشاركين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$existingRecord = json_decode(file_get_contents('../backend/المشاركين.php?id=' . $id), true);

// Check if record exists
if (empty($existingRecord)) {
    echo 'Record not found.';
    exit;
}

// Set page title
$pageTitle = 'Edit المشاركين';

// Include header
include 'header.php';

?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $pageTitle ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-900">Name:</label>
            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $existingRecord['name'] ?>">
        </div>

        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-slate-900">Email:</label>
            <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-slate-900 placeholder:text-slate-400 border border-slate-300 rounded-lg focus:outline-none focus:border-indigo-500" value="<?= $existingRecord['email'] ?>">
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">Save Changes</button>
    </form>
</div>

<!-- Include footer -->
<?php include 'footer.php'; ?>

<script>
    // Fetch existing record details via GET
    fetch('../backend/المشاركين.php?id=' + <?= $id ?>)
        .then(response => response.json())
        .then(data => {
            // Populate form fields
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', function(event) {
        event.preventDefault();

        // Get form data
        const formData = new FormData(this);

        // Send AJAX PUT request
        fetch('../backend/المشاركين.php', {
            method: 'PUT',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Redirect to list page
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.message);
                }
            })
            .catch(error => console.error(error));
    });
</script>


**header.php**

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <!-- Page content -->
    <div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
        <!-- ... -->


**footer.php**

    </div>
</body>
</html>


**backend/المشاركين.php**

<?php
// Check if PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Get form data
    $id = $_GET['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];

    // Update record
    $updateQuery = "UPDATE المشاركين SET name = '$name', email = '$email' WHERE id = '$id'";
    $updateResult = mysqli_query($conn, $updateQuery);

    // Check if update was successful
    if ($updateResult) {
        echo json_encode(array('success' => true));
    } else {
        echo json_encode(array('success' => false, 'message' => 'Error updating record'));
    }
} else {
    // Fetch existing record details via GET
    $id = $_GET['id'];
    $query = "SELECT * FROM المشاركين WHERE id = '$id'";
    $result = mysqli_query($conn, $query);

    // Check if record exists
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode($row);
    } else {
        echo json_encode(array());
    }
}
?>


Note: This code assumes you have a MySQL database connection established in the `backend/المشاركين.php` file. You'll need to replace the `mysqli_query` and `mysqli_num_rows` functions with your own database connection and query execution methods. Additionally, this code does not include any error handling or security measures, so you should add those as needed to ensure the security and reliability of your application.