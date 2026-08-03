**create_المزارع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Include database connection
require_once '../config/database.php';

// Create connection
$conn = new mysqli($db_host, $db_username, $db_password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get module slug
$mod_slug = 'المزارع';

// Get form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate form data
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $area = trim($_POST['area']);

    // Check if form data is valid
    if (!empty($name) && !empty($description) && !empty($location) && !empty($area)) {
        // Insert data into database
        $sql = "INSERT INTO المزارع (name, description, location, area) VALUES ('$name', '$description', '$location', '$area')";
        if ($conn->query($sql) === TRUE) {
            // Redirect back to list page
            header('Location: list_' . $mod_slug . '.php');
            exit;
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Please fill in all fields.";
    }
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مزرعة جديدة</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .emerald-600 {
            color: #008751;
        }
        .teal-500 {
            color: #0097a7;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">إضافة مزرعة جديدة</h1>
        <form id="create-form" method="post" enctype="multipart/form-data">
            <div class="mb-4">
                <label for="name" class="block text-gray-700 text-sm font-bold mb-2">اسم المزرعة:</label>
                <input type="text" id="name" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="اسم المزرعة">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-gray-700 text-sm font-bold mb-2">وصف المزرعة:</label>
                <textarea id="description" name="description" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="وصف المزرعة"></textarea>
            </div>
            <div class="mb-4">
                <label for="location" class="block text-gray-700 text-sm font-bold mb-2">موقع المزرعة:</label>
                <input type="text" id="location" name="location" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="موقع المزرعة">
            </div>
            <div class="mb-4">
                <label for="area" class="block text-gray-700 text-sm font-bold mb-2">مساحة المزرعة:</label>
                <input type="text" id="area" name="area" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="مساحة المزرعة">
            </div>
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">إضافة</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#create-form').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: '../backend/المزارع.php',
                    data: $(this).serialize(),
                    success: function(data) {
                        if (data === 'success') {
                            window.location.href = 'list_' + '<?php echo $mod_slug; ?>' + '.php';
                        } else {
                            alert('Error: ' + data);
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>

**Note:** This code assumes that you have a database connection established and a table named `المزارع` with columns `name`, `description`, `location`, and `area`. You should replace the database connection details and table name with your actual database configuration. Additionally, this code uses the `mysqli` extension for database interactions, which is deprecated in PHP 7.0 and removed in PHP 8.0. You should consider using the `PDO` extension or `mysqli` with prepared statements for better security and performance.