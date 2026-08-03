**create_مشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12 2xl:p-12">
    <div class="bg-white rounded-lg shadow-md p-4 md:p-6 lg:p-8 xl:p-8 2xl:p-8">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">إضافة مشروع جديد</h2>
        <form id="create-project-form">
            <div class="mb-4">
                <label for="project_name" class="block text-sm font-bold text-gray-700 mb-2">اسم المشروع</label>
                <input type="text" id="project_name" name="project_name" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-emerald-600 focus:ring-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="project_description" class="block text-sm font-bold text-gray-700 mb-2">وصف المشروع</label>
                <textarea id="project_description" name="project_description" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-emerald-600 focus:ring-emerald-600" required></textarea>
            </div>
            <div class="mb-4">
                <label for="project_start_date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ بداية المشروع</label>
                <input type="date" id="project_start_date" name="project_start_date" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-emerald-600 focus:ring-emerald-600" required>
            </div>
            <div class="mb-4">
                <label for="project_end_date" class="block text-sm font-bold text-gray-700 mb-2">تاريخ نهاية المشروع</label>
                <input type="date" id="project_end_date" name="project_end_date" class="block w-full px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md focus:border-emerald-600 focus:ring-emerald-600" required>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-md">إضافة المشروع</button>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#create-project-form').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            $.ajax({
                type: 'POST',
                url: '../backend/مشاريع.php',
                data: formData,
                success: function(response) {
                    if (response == 'success') {
                        window.location.href = 'list_مشاريع.php';
                    } else {
                        alert('Error adding project');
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


**Note:** This code assumes you have jQuery and Bootstrap installed in your project. Also, make sure to replace `../backend/مشاريع.php` with the actual URL of your backend script that handles the form submission.