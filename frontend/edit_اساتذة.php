**edit_اساتذة.php**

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

// Fetch existing record details
$existingRecord = json_decode(file_get_contents('../backend/اساتذة.php?id=' . $id), true);

// Check if record exists
if (!$existingRecord) {
    echo 'Record not found';
    exit;
}

// Set page title
$pageTitle = 'Edit ' . $existingRecord['name'];

// Include header
include 'header.php';

?>

<!-- Main content -->
<main class="max-w-7xl mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold text-slate-900 mb-4"><?= $pageTitle ?></h1>

    <!-- Form -->
    <form id="edit-form" class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4">
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-700">Name:</label>
            <input type="text" id="name" name="name" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" value="<?= $existingRecord['name'] ?>">
        </div>
        <div class="mb-4">
            <label for="email" class="block text-sm font-medium text-slate-700">Email:</label>
            <input type="email" id="email" name="email" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" value="<?= $existingRecord['email'] ?>">
        </div>
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-slate-700">Phone:</label>
            <input type="tel" id="phone" name="phone" class="block w-full px-4 py-2 text-sm text-slate-700 bg-white border border-slate-300 rounded-md focus:outline-none focus:border-indigo-500" value="<?= $existingRecord['phone'] ?>">
        </div>
        <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">Update</button>
    </form>
</main>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Populate form fields
        $.ajax({
            type: 'GET',
            url: '../backend/اساتذة.php?id=<?= $id ?>',
            dataType: 'json',
            success: function(data) {
                $('#name').val(data.name);
                $('#email').val(data.email);
                $('#phone').val(data.phone);
            }
        });

        // Submit form via AJAX
        $('#edit-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/اساتذة.php',
                data: $(this).serialize(),
                success: function() {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                }
            });
        });
    });
</script>

<!-- Include footer -->
<?php include 'footer.php'; ?>


**backend/اساتذة.php**

<?php
// Check if id is set
if (!isset($_GET['id'])) {
    echo 'Invalid request';
    exit;
}

// Connect to database
$conn = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

// Get record details
$stmt = $conn->prepare('SELECT * FROM اساتذة WHERE id = :id');
$stmt->bindParam(':id', $_GET['id']);
$stmt->execute();
$record = $stmt->fetch();

// Return record details as JSON
echo json_encode($record);

// Close database connection
$conn = null;
?>


**header.php**

<!-- Header content -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-slate-900 text-white py-4">
        <nav class="container mx-auto flex justify-between items-center">
            <a href="#" class="text-lg font-bold">Logo</a>
            <ul class="flex items-center space-x-4">
                <li><a href="#" class="text-sm font-medium hover:text-indigo-500">Home</a></li>
                <li><a href="#" class="text-sm font-medium hover:text-indigo-500">About</a></li>
                <li><a href="#" class="text-sm font-medium hover:text-indigo-500">Contact</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
</body>
</html>


**footer.php**

<!-- Footer content -->
<footer class="bg-slate-900 text-white py-4">
    <div class="container mx-auto text-center">
        <p>&copy; 2023 Company Name</p>
    </div>
</footer>


Note: Replace `database`, `username`, and `password` with your actual database credentials. Also, make sure to update the `backend/اساتذة.php` file to match your database schema.