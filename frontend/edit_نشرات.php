**edit_نشرات.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via AJAX
$js = '
<script>
    $(document).ready(function() {
        $.get("../backend/نشرات.php?id=' . $id . '").done(function(data) {
            $("#title").val(data.title);
            $("#content").val(data.content);
        });
    });
</script>
';

// Output HTML
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل نشر</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #0d6efd;
        }
        .teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">تعديل نشر</h1>
        <form id="edit-form" class="bg-white p-4 rounded shadow-md">
            <div class="mb-4">
                <label for="title" class="block text-gray-700 text-sm font-bold mb-2">العنوان</label>
                <input type="text" id="title" name="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
            </div>
            <div class="mb-4">
                <label for="content" class="block text-gray-700 text-sm font-bold mb-2">المحتوى</label>
                <textarea id="content" name="content" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#edit-form").submit(function(event) {
                event.preventDefault();
                $.ajax({
                    type: "PUT",
                    url: "../backend/نشرات.php",
                    data: $(this).serialize() + "&id=" + <?php echo $id; ?>,
                    success: function(data) {
                        window.location.href = "list_<?php echo str_replace(' ', '_', $_SESSION['mod_slug']); ?>.php";
                    }
                });
            });
        });
    </script>
    <?php echo $js; ?>
</body>
</html>

**backend/نشرات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Fetch existing record details
$query = "SELECT * FROM نشرات WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Output JSON
echo json_encode($row);
?>