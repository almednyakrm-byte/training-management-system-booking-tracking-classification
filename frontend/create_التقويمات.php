**create_التقويمات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12 xl:px-24">
    <h1 class="text-3xl font-bold text-slate-900 mb-4">إضافة تقويم</h1>

    <form id="create-form" class="bg-white rounded-lg shadow-md p-4">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-900">اسم التقويم</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-slate-900">وصف التقويم</label>
                <textarea id="description" name="description" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
            </div>
            <div>
                <label for="start_date" class="block text-sm font-medium text-slate-900">تاريخ البداية</label>
                <input type="date" id="start_date" name="start_date" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div>
                <label for="end_date" class="block text-sm font-medium text-slate-900">تاريخ النهاية</label>
                <input type="date" id="end_date" name="end_date" class="block w-full p-2 mt-1 text-sm text-slate-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
        </div>

        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg">إضافة</button>
    </form>
</div>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/التقويمات.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_التقويمات.php';
                    } else {
                        alert('Error: ' + response);
                    }
                }
            });
        });
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/التقويمات.php**

<?php
// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
include 'db.php';

// Get form data
$name = $_POST['name'];
$description = $_POST['description'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];

// Insert data into database
$query = "INSERT INTO التقويمات (name, description, start_date, end_date) VALUES ('$name', '$description', '$start_date', '$end_date')";
mysqli_query($conn, $query);

// Redirect back to list page
header('Location: list_التقويمات.php');
exit;
?>