**list_مبيعات.php**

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
    <title>مبيعات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        /* Custom color palette */
        :root {
            --emerald-600: #0d9488;
            --teal-500: #0097a7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <header class="bg-white shadow-md p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-lg font-bold text-emerald-600">الرئيسية</a>
            <div class="flex items-center">
                <p class="mr-2 text-gray-600">مرحباً, <?= $_SESSION['username'] ?></p>
                <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل الخروج</button>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl font-bold text-emerald-600">مبيعات</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مبيعات.php'">إضافة جديد</button>
        <div class="mt-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-emerald-600" placeholder="بحث...">
            <div class="flex justify-between items-center mt-2">
                <table class="w-full table-auto">
                    <thead>
                        <tr>
                            <th class="px-4 py-2">المسمى</th>
                            <th class="px-4 py-2">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody id="records">
                        <!-- Records will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script>
        // Fetch records from backend
        fetch('../backend/مبيعات.php')
            .then(response => response.json())
            .then(data => {
                const records = document.getElementById('records');
                data.forEach(record => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="px-4 py-2">${record.اسم}</td>
                        <td class="px-4 py-2">
                            <a href="edit_مبيعات.php?id=${record.id}" class="text-emerald-600 hover:text-emerald-700">تعديل</a>
                            <button class="ml-2 bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="deleteRecord(${record.id})">حذف</button>
                        </td>
                    `;
                    records.appendChild(row);
                });
            })
            .catch(error => console.error(error));

        // Delete record
        function deleteRecord(id) {
            fetch('../backend/مبيعات.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('تم حذف البيانات بنجاح');
                    location.reload();
                } else {
                    alert('حدث خطأ أثناء حذف البيانات');
                }
            })
            .catch(error => console.error(error));
        }

        // Search functionality
        const searchInput = document.getElementById('search');
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase();
            const records = document.getElementById('records');
            Array.from(records.children).forEach(row => {
                const cell = row.cells[0];
                if (cell.textContent.toLowerCase().includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

This code includes the following features:

1. Session validation: Redirects to login.php if the user is not authenticated.
2. Header navigation: Links to index.php, current user info, and logout.
3. Table showing list of records with actions: Edit (link to edit_مبيعات.php?id=X) and Delete (AJAX call to backend).
4. 'Add New Item' button linking to create_مبيعات.php.
5. Search bar filtering elements in real-time.
6. AJAX Javascript (Fetch API) fetching list records from '../backend/مبيعات.php' (GET) and DELETE requests.

Note: This code assumes that the backend API is implemented in a separate file (`../backend/مبيعات.php`) and is responsible for handling the GET and DELETE requests.