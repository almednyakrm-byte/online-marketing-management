**list_نشرات.php**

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
    <title>نشرات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d6efd;
        }
        .text-teal-500 {
            color: #0fc2c9;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <div class="container mx-auto p-4 mt-4">
        <div class="flex justify-between items-center">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-white mr-2">مرحباً, <?php echo $_SESSION['username']; ?></span>
                <a href="logout.php" class="text-teal-500 hover:text-white">تسجيل خروج</a>
            </div>
        </div>
        <div class="mt-4">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_نشرات.php'">إضافة عنصر جديد</button>
        </div>
        <div class="mt-4">
            <input type="search" id="search" class="bg-gray-100 rounded w-full py-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-200" placeholder="بحث...">
        </div>
        <div class="mt-4">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3 px-6">العنصر</th>
                        <th scope="col" class="py-3 px-6">الإجراءات</th>
                    </tr>
                </thead>
                <tbody id="records">
                    <?php
                    // Fetch records from backend
                    $url = '../backend/نشرات.php';
                    $response = file_get_contents($url);
                    $data = json_decode($response, true);
                    foreach ($data as $record) {
                        ?>
                        <tr>
                            <td class="py-4 px-6"><?php echo $record[' العنصر']; ?></td>
                            <td class="py-4 px-6">
                                <a href="edit_نشرات.php?id=<?php echo $record['id']; ?>" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(<?php echo $record['id']; ?>)">حذف</button>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Search bar filtering
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const records = document.getElementById('records').getElementsByTagName('tr');
            for (let i = 0; i < records.length; i++) {
                const record = records[i];
                const title = record.cells[0].textContent.toLowerCase();
                if (title.includes(searchValue)) {
                    record.style.display = '';
                } else {
                    record.style.display = 'none';
                }
            }
        });

        // Delete record using AJAX
        function deleteRecord(id) {
            if (confirm('هل أنت متأكد من حذف هذا العنصر؟')) {
                fetch('../backend/نشرات.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('تم حذف العنصر بنجاح');
                        location.reload();
                    } else {
                        alert('حدث خطأ أثناء حذف العنصر');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
    </script>
</body>
</html>

**backend/نشرات.php**

<?php
// Fetch records from database
$data = array();
// Replace with your database connection and query
// $conn = mysqli_connect('localhost', 'username', 'password', 'database');
// $query = "SELECT * FROM نشرات";
// $result = mysqli_query($conn, $query);
// while ($row = mysqli_fetch_assoc($result)) {
//     $data[] = $row;
// }
// mysqli_close($conn);

// Return JSON data
header('Content-Type: application/json');
echo json_encode($data);
?>

Note: Replace the backend code with your actual database connection and query.