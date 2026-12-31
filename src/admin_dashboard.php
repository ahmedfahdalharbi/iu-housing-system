<?php
require_once __DIR__ . '/config.php';
// الاتصال بقاعدة البيانات
$host = 'localhost';  // يمكن تغييره إذا كنت تستخدم خادمًا خارجيًا
$user = 'root';  // اسم المستخدم لقاعدة البيانات
$password = '';  // كلمة المرور لقاعدة البيانات
$dbname = 'mywebsite';  // اسم قاعدة البيانات الخاصة بك
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب بيانات الحجز (الغرف مع المستخدمين)
$sql_rooms = "SELECT b.room_number, b.level, b.Term, u.name AS user_name, u.id AS user_id
              FROM bookings b
              LEFT JOIN user u ON b.student_id = u.id";
$result_rooms = $conn->query($sql_rooms);

// جلب بيانات المستخدمين
$sql_users = "SELECT * FROM user";
$result_users = $conn->query($sql_users);

// جلب بيانات العناصر
$sql_items = "SELECT * FROM items";
$result_items = $conn->query($sql_items);

// دالة لحذف مستخدم
if (isset($_GET['delete_user'])) {
    $user_id = $_GET['delete_user'];
    $delete_sql = "DELETE FROM user WHERE id = $user_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "User deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// دالة لحذف حجز غرفة
if (isset($_GET['delete_room'])) {
    $room_number = $_GET['delete_room'];
    $delete_sql = "DELETE FROM bookings WHERE room_number = $room_number";
    if ($conn->query($delete_sql) === TRUE) {
        echo "Room booking deleted successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// دالة لتعديل حالة اليونت (في حال تم إضافتها)
if (isset($_POST['update_unit'])) {
    $unit_id = $_POST['unit_id'];
    $status = $_POST['status'];
    $update_sql = "UPDATE units SET status = '$status' WHERE unit_id = $unit_id";
    if ($conn->query($update_sql) === TRUE) {
        echo "Unit status updated!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// معالجة البيانات عند حفظ المستخدم
if (isset($_POST['save_user'])) {
    $name = $_POST['name'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $college = $_POST['college'];
    $region = $_POST['region'];
    $term = $_POST['term'];
    $level = $_POST['level'];
    $password = $_POST['password_1'];

    // إضافة أو تحديث المستخدم
    if (isset($_GET['edit_id'])) {
        $user_id = $_GET['edit_id'];

        // إذا تم تغيير كلمة المرور
        if (!empty($password)) {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $update_sql = "UPDATE user SET name = '$name', username = '$username', email = '$email', college = '$college', region = '$region', term = '$term', level = '$level', password = '$password' WHERE id = $user_id";
        } else {
            $update_sql = "UPDATE user SET name = '$name', username = '$username', email = '$email', college = '$college', region = '$region', term = '$term', level = '$level' WHERE id = $user_id";
        }
        if ($conn->query($update_sql) === TRUE) {
            echo "User updated successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        if (!empty($password)) {
            $password = password_hash($password, PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO user (name, username, email, college, region, term, level, password) VALUES ('$name', '$username', '$email', '$college', '$region', '$term', '$level', '$password')";
        }
        if ($conn->query($insert_sql) === TRUE) {
            echo "New user created successfully!";
        } else {
            echo "Error: " . $conn->error;
        }
    }
}

// إذا كان هناك ID تعديل (edit_id) ، جلب البيانات الخاصة بهذا المستخدم
$user = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $user_sql = "SELECT * FROM user WHERE id = $edit_id";
    $user_result = $conn->query($user_sql);
    $user = $user_result->fetch_assoc();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background-color: #2c3e50;
            padding-top: 30px;
            color: white;
        }
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            font-size: 18px;
        }
        .sidebar a:hover {
            background-color: #34495e;
            color: white;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 10px;
            margin: 10px;
        }
        .card-body {
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h3 class="text-center text-white">Admin Dashboard</h3>
    <a href="#">Dashboard</a>
    <a href="#">Rooms</a>
    <a href="#">Users</a>
    <a href="#">Items</a>
    <a href="#">Units</a>
    <a href="#">Settings</a>
</div>

<!-- Content -->
<div class="content">
    <div class="container-fluid">
        <!-- Dashboard Stats -->
        <div class="row">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Rooms</h5>
                        <p>120</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Users</h5>
                        <p>350</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Total Items</h5>
                        <p>45</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h5>Active Units</h5>
                        <p>20</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Room Management -->
        <h2 class="text-center">Room Management</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Room Number</th>
                    
                    <th>User Name</th>
                 
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result_rooms->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['room_number'] ?></td>
                        <td><?= $row['level'] ?></td>
                        <td><?= $row['Term'] ?></td>
                        <td><?= $row['user_name'] ?></td>
                        <td>
                            <a href="?delete_room=<?= $row['room_number'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this room?');">Delete Room</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- User Management Form -->
        <h2 class="text-center">User Management</h2>

        <form method="post" action="">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>University ID</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>College</label>
                <select name="college" class="form-control" required>
                    <option value="">Select College</option>
                    <option value="computer" <?php if (($user['college'] ?? '') == 'computer') echo 'selected'; ?>>Computer</option>
                    <option value="engineering" <?php if (($user['college'] ?? '') == 'engineering') echo 'selected'; ?>>Engineering</option>
                    <option value="science" <?php if (($user['college'] ?? '') == 'science') echo 'selected'; ?>>Science</option>
                </select>
            </div>
            <div class="form-group">
                <label>Region</label>
                <input type="text" name="region" class="form-control" value="<?php echo htmlspecialchars($user['region'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="term" class="form-control" value="<?php echo htmlspecialchars($user['term'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Level</label>
                <input type="text" name="level" class="form-control" value="<?php echo htmlspecialchars($user['level'] ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label>Password (Leave blank to keep current password)</label>
                <input type="password" name="password_1" class="form-control">
            </div>
            <button type="submit" name="save_user" class="btn btn-primary btn-block">Save User</button>
        </form>

        <!-- Existing Users -->
        <h3 class="mt-5">Existing Users</h3>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>University ID</th>
                    <th>Email</th>
                    <th>College</th>
                    <th>Region</th>
                    <th>Phone Number</th>
                    <th>Level</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result_users->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['email'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['college'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['region'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['term'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['level'] ?? ''); ?></td>
                        <td>
                            <a href="?edit_id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?delete_user=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>

<?php
// إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>
