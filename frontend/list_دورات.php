**list_دورات.php**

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
    <title>دورات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-slate-900 {
            background-color: #1A1D23;
        }
        .text-indigo-500 {
            color: #6B5CFF;
        }
        .text-slate-900 {
            color: #1A1D23;
        }
    </style>
</head>
<body class="bg-slate-900">
    <div class="container mx-auto p-4">
        <header class="flex justify-between items-center mb-4">
            <a href="index.php" class="text-indigo-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-slate-900 mr-2">مرحباً, <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-indigo-500 hover:text-white">تسجيل خروج</a>
            </div>
        </header>
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-indigo-500 text-3xl">دورات</h1>
            <a href="create_دورات.php" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة جديد</a>
        </div>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="bg-gray-800 text-white border border-gray-700 rounded w-full py-2 pl-10" placeholder="بحث...">
            <button id="search-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">بحث</button>
        </div>
        <table class="w-full border-collapse border border-gray-700">
            <thead>
                <tr>
                    <th class="border border-gray-700 px-4 py-2">العنوان</th>
                    <th class="border border-gray-700 px-4 py-2">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <!-- Records will be loaded here -->
            </tbody>
        </table>
    </div>

    <script>
        const searchInput = document.getElementById('search');
        const searchBtn = document.getElementById('search-btn');
        const recordsTable = document.getElementById('records');

        searchBtn.addEventListener('click', () => {
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/دورات.php', {
                    method: 'GET',
                    params: { search: searchQuery }
                })
                .then(response => response.json())
                .then(data => {
                    const recordsHtml = data.map(record => `
                        <tr>
                            <td class="border border-gray-700 px-4 py-2">${record.عنوان}</td>
                            <td class="border border-gray-700 px-4 py-2">
                                <a href="edit_دورات.php?id=${record.id}" class="text-indigo-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `).join('');
                    recordsTable.innerHTML = recordsHtml;
                });
            } else {
                fetch('../backend/دورات.php')
                .then(response => response.json())
                .then(data => {
                    const recordsHtml = data.map(record => `
                        <tr>
                            <td class="border border-gray-700 px-4 py-2">${record.عنوان}</td>
                            <td class="border border-gray-700 px-4 py-2">
                                <a href="edit_دورات.php?id=${record.id}" class="text-indigo-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        </tr>
                    `).join('');
                    recordsTable.innerHTML = recordsHtml;
                });
            }
        });

        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا السجل؟')) {
                fetch('../backend/دورات.php', {
                    method: 'DELETE',
                    params: { id }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف السجل بنجاح');
                        window.location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف السجل');
                    }
                });
            }
        }
    </script>
</body>
</html>


**backend/دورات.php**

<?php
// Database connection
$conn = new mysqli('localhost', 'username', 'password', 'database');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Search query
$searchQuery = $_GET['search'] ?? '';

// SQL query
$sql = "SELECT * FROM دورات";
if ($searchQuery) {
    $sql .= " WHERE عنوان LIKE '%$searchQuery%'";
}

$result = $conn->query($sql);

$data = array();
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

// JSON response
header('Content-Type: application/json');
echo json_encode($data);

$conn->close();


Note: This is a basic example and you should adjust it according to your needs and database schema. Also, make sure to replace the placeholders with your actual database credentials and table name.