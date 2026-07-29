**create_دورات.php**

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

// Check if form has been submitted
if (isset($_POST['submit'])) {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $duration = trim($_POST['duration']);

    if (!empty($name) && !empty($description) && !empty($price) && !empty($duration)) {
        // Insert data into database
        $query = "INSERT INTO دورات (name, description, price, duration) VALUES ('$name', '$description', '$price', '$duration')";
        $result = mysqli_query($conn, $query);

        if ($result) {
            // Redirect back to list page
            header('Location: list_دورات.php');
            exit;
        } else {
            echo 'Error inserting data';
        }
    } else {
        echo 'Please fill in all fields';
    }
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة دورة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f7f7;
        }
        .bg-slate-900 {
            background-color: #1a1a1a;
        }
        .text-indigo-500 {
            color: #6b6bcf;
        }
    </style>
</head>
<body class="bg-slate-900 text-white">
    <div class="max-w-md mx-auto p-4 mt-4 bg-white rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-4">إضافة دورة جديدة</h2>
        <form id="create-form" method="post">
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium mb-2">اسم الدورة</label>
                <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="اسم الدورة">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-medium mb-2">وصف الدورة</label>
                <textarea id="description" name="description" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="وصف الدورة"></textarea>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium mb-2">سعر الدورة</label>
                <input type="number" id="price" name="price" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="سعر الدورة">
            </div>
            <div class="mb-4">
                <label for="duration" class="block text-sm font-medium mb-2">مدة الدورة</label>
                <input type="text" id="duration" name="duration" class="block w-full p-2 pl-10 text-sm text-gray-700 placeholder-gray-400 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="مدة الدورة">
            </div>
            <button type="submit" id="submit-btn" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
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
                    url: '../backend/دورات.php',
                    data: formData,
                    success: function(data) {
                        if (data == 'success') {
                            window.location.href = 'list_دورات.php';
                        } else {
                            alert('Error adding data');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** This code assumes that you have a `backend/db.php` file that connects to your database and a `backend/دورات.php` file that handles the form submission. You will need to modify the code to match your specific database schema and backend logic.