**list_المشاركين.php**

<?php
// Session validation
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
    <title>المشاركين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #333;
            color: #fff;
            padding: 1rem;
            text-align: center;
        }
        .header a {
            color: #fff;
            text-decoration: none;
        }
        .header a:hover {
            color: #ccc;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 1rem;
            text-align: left;
        }
        .table th {
            background-color: #333;
            color: #fff;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="mx-2">|</span>
        <span><?= $_SESSION['username'] ?></span>
        <span class="mx-2">|</span>
        <a href="logout.php">تسجيل خروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">المشاركين</h1>
        <button class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_المشاركين.php'">إضافة جديد</button>
        <div class="flex justify-center mt-4">
            <input type="search" class="search-bar" id="search-input" placeholder="بحث...">
        </div>
        <table class="table mt-4">
            <thead>
                <tr>
                    <th>اسم المشارك</th>
                    <th>تاريخ الميلاد</th>
                    <th>جنس</th>
                    <th>حالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="table-body">
                <!-- Table records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search-input');
        const tableBody = document.getElementById('table-body');

        searchInput.addEventListener('input', async () => {
            const searchQuery = searchInput.value.trim();
            const response = await fetch(`../backend/المشاركين.php?search=${searchQuery}`);
            const data = await response.json();
            tableBody.innerHTML = '';
            data.forEach((record) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.اسم_المشارك}</td>
                    <td>${record.تاريخ_الولادة}</td>
                    <td>${record.الجنس}</td>
                    <td>${record.الحالة}</td>
                    <td>
                        <a href="edit_المشاركين.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        });

        async function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا المشارك؟')) {
                const response = await fetch(`../backend/المشاركين.php?delete=${id}`, { method: 'DELETE' });
                if (response.ok) {
                    alert('تم حذف المشارك بنجاح!');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف المشارك!');
                }
            }
        }

        async function loadRecords() {
            const response = await fetch('../backend/المشاركين.php');
            const data = await response.json();
            tableBody.innerHTML = '';
            data.forEach((record) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${record.اسم_المشارك}</td>
                    <td>${record.تاريخ_الولادة}</td>
                    <td>${record.الجنس}</td>
                    <td>${record.الحالة}</td>
                    <td>
                        <a href="edit_المشاركين.php?id=${record.id}" class="text-indigo-500 hover:text-indigo-700">تعديل</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteRecord(${record.id})">حذف</button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        loadRecords();
    </script>
</body>
</html>

**backend/المشاركين.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Search query
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
    $query = "SELECT * FROM المشاركين WHERE اسم_المشارك LIKE '%$searchQuery%' OR تاريخ_الولادة LIKE '%$searchQuery%' OR الجنس LIKE '%$searchQuery%' OR الحالة LIKE '%$searchQuery%'";
} else {
    $query = "SELECT * FROM المشاركين";
}

// Delete record
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM المشاركين WHERE id = '$id'";
    $conn->query($query);
    echo json_encode(array('success' => true));
    exit;
}

// Fetch records
$result = $conn->query($query);
$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
?>