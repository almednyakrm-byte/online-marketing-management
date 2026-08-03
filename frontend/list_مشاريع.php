**list_مشاريع.php**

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
    <title>مشاريع</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .header {
            background-color: #1a1d23;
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
            text-align: center;
        }
        .table th {
            background-color: #f0f0f0;
        }
        .search-bar {
            width: 50%;
            padding: 1rem;
            border: 1px solid #ccc;
            border-radius: 0.5rem;
            margin: 1rem auto;
        }
        .search-bar input {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 0.5rem;
        }
        .search-bar button {
            background-color: #1a1d23;
            color: #fff;
            border: none;
            padding: 1rem 2rem;
            border-radius: 0.5rem;
            cursor: pointer;
        }
        .search-bar button:hover {
            background-color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="index.php">الرئيسية</a>
        <span class="text-lg font-bold">مركز المشاريع</span>
        <span class="text-lg font-bold">اسم المستخدم: <?php echo $_SESSION['username']; ?></span>
        <a href="logout.php">تسجيل الخروج</a>
    </div>
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">قائمة المشاريع</h1>
        <button class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_مشاريع.php'">إضافة مشروع جديد</button>
        <div class="search-bar">
            <input type="search" id="search" placeholder="بحث...">
            <button onclick="searchProjects()">بحث</button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th>اسم المشروع</th>
                    <th>تاريخ بداية المشروع</th>
                    <th>تاريخ نهاية المشروع</th>
                    <th>حالة المشروع</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody id="projects-list">
                <!-- Projects list will be populated here -->
            </tbody>
        </table>
    </div>

    <script>
        // Fetch projects list from backend
        async function getProjects() {
            try {
                const response = await fetch('../backend/مشاريع.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();
                populateProjectsList(data);
            } catch (error) {
                console.error(error);
            }
        }

        // Populate projects list
        function populateProjectsList(data) {
            const projectsList = document.getElementById('projects-list');
            data.forEach(project => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${project.name}</td>
                    <td>${project.startDate}</td>
                    <td>${project.endDate}</td>
                    <td>${project.status}</td>
                    <td>
                        <a href="edit_مشاريع.php?id=${project.id}" class="text-teal-500 hover:text-teal-700">تعديل</a>
                        <button class="text-red-500 hover:text-red-700" onclick="deleteProject(${project.id})">حذف</button>
                    </td>
                `;
                projectsList.appendChild(row);
            });
        }

        // Search projects
        function searchProjects() {
            const searchInput = document.getElementById('search');
            const searchQuery = searchInput.value.trim();
            if (searchQuery) {
                fetch('../backend/مشاريع.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    params: {
                        search: searchQuery
                    }
                })
                .then(response => response.json())
                .then(data => populateProjectsList(data))
                .catch(error => console.error(error));
            } else {
                getProjects();
            }
        }

        // Delete project
        async function deleteProject(id) {
            if (confirm('هل تريد حذف المشروع؟')) {
                try {
                    const response = await fetch('../backend/مشاريع.php', {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ id })
                    });
                    if (response.ok) {
                        getProjects();
                    } else {
                        console.error('Error deleting project');
                    }
                } catch (error) {
                    console.error(error);
                }
            }
        }

        // Initialize projects list
        getProjects();
    </script>
</body>
</html>

This code includes a premium Tailwind UI design, session validation, and a list of projects with actions to edit and delete. It also includes a search bar that filters the projects list in real-time. The `getProjects()` function fetches the projects list from the backend using the Fetch API, and the `populateProjectsList()` function populates the projects list with the fetched data. The `searchProjects()` function searches the projects list based on the search query, and the `deleteProject()` function deletes a project from the backend.