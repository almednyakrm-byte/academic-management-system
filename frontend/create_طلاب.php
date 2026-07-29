<?php
// Start session
session_start();

// Validate session
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../backend/db.php';

// Set module slug
$mod_slug = 'طلاب';

// Set page title
$page_title = 'Create ' . $mod_slug;

// Include header
require_once 'header.php';
?>

<main class="h-screen md:h-screen md:overflow-hidden overflow-auto md:pt-4 pt-6 md:pl-0 pl-6">
    <div class="container mx-auto p-4 pt-6 md:p-6 md:pt-0">
        <div class="flex flex-wrap -mx-4">
            <div class="w-full lg:w-8/12 xl:w-9/12 p-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h2 class="text-lg font-bold text-slate-900 mb-4">Create <?php echo $mod_slug; ?></h2>
                    <form id="create-form">
                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-slate-900">Name</label>
                            <input type="text" id="name" name="name" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter name">
                        </div>
                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-slate-900">Email</label>
                            <input type="email" id="email" name="email" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter email">
                        </div>
                        <div class="mb-4">
                            <label for="phone" class="block text-sm font-medium text-slate-900">Phone</label>
                            <input type="text" id="phone" name="phone" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter phone number">
                        </div>
                        <div class="mb-4">
                            <label for="address" class="block text-sm font-medium text-slate-900">Address</label>
                            <textarea id="address" name="address" class="block w-full p-2 pl-10 text-sm text-gray-700 rounded-lg shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" placeholder="Enter address"></textarea>
                        </div>
                        <button type="submit" class="py-2 px-4 bg-indigo-500 text-white rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">Create</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    $(document).ready(function() {
        $('#create-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'POST',
                url: '../backend/طلاب.php',
                data: $(this).serialize(),
                success: function(data) {
                    window.location.href = 'list_<?php echo $mod_slug; ?>.php';
                }
            });
        });
    });
</script>

<?php
// Include footer
require_once 'footer.php';
?>