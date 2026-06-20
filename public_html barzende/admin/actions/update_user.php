<?php
// Include database connection file
include "header.php";
include "db_connect.php";

// Initialize variables
$id = isset($_GET['id']) ? $_GET['id'] : null;
$message = '';

// Handle the form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture and sanitize inputs
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $cast = mysqli_real_escape_string($conn, $_POST['user_cast']);
    $role = mysqli_real_escape_string($conn, $_POST['user_role']);
    $email = mysqli_real_escape_string($conn, $_POST['user_email']);
    $cnic = mysqli_real_escape_string($conn, $_POST['user_cnic']);
    $phone = mysqli_real_escape_string($conn, $_POST['user_phone']);
    $password = mysqli_real_escape_string($conn, $_POST['user_password']);

    // Encrypt the password if provided
    $hashed_password = !empty($password) ? password_hash($password, PASSWORD_DEFAULT) : null;

    // Handle the image upload
    $image = $_FILES['user_image'];
    $target_dir = "img/";
    $target_file = $target_dir . basename($image["name"]);
    $image_uploaded = false;

    if ($image['size'] > 0) {
        $check = getimagesize($image["tmp_name"]);
        if ($check !== false && $image['size'] <= 5000000 && in_array(strtolower(pathinfo($target_file, PATHINFO_EXTENSION)), ["jpg", "jpeg", "png", "gif"])) {
            if (move_uploaded_file($image["tmp_name"], $target_file)) {
                $image_uploaded = true;
            } else {
                $message = "Error uploading image.";
            }
        } else {
            $message = "Invalid image file.";
        }
    }

    // Prepare update statement
    $query = "UPDATE admin_users SET name = ?, cast = ?, role = ?, email = ?, cnic = ?, phone = ?";
    $params = [$name, $cast, $role, $email, $cnic, $phone];
    $types = "ssssss";

    if ($image_uploaded) {
        $query .= ", image = ?";
        $params[] = $target_file;
        $types .= "s";
    }
    if (!empty($hashed_password)) {
        $query .= ", password = ?";
        $params[] = $hashed_password;
        $types .= "s";
    }
    $query .= " WHERE id = ?";
    $params[] = $id;
    $types .= "i";

    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);

    // Execute the statement and check for errors
    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully'); window.location.href='../user.php';</script>";
    } else {
        $message = "Error updating user: " . $stmt->error;
    }

    // Close the statement
    $stmt->close();
}

// Fetch user details if ID is set
if (!empty($id)) {
    $stmt = $conn->prepare("SELECT * FROM admin_users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!$user) {
        echo "<script>alert('User not found'); window.location.href='../user.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('No user ID specified'); window.location.href='../user.php';</script>";
    exit;
}
?>
<style>
    .form-group{
        padding-bottom: 20px;
    }
</style>
<div class="container mt-5">
    <h2>Edit User</h2>
    <?php if ($message) : ?>
        <div class="alert alert-info"><?php echo $message; ?></div>
    <?php endif; ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        <div class="form-group">
            <label for="user_name">User Name</label>
            <input type="text" class="form-control" id="user_name" name="user_name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_cast">User Cast</label>
            <input type="text" class="form-control" id="user_cast" name="user_cast" value="<?php echo htmlspecialchars($user['cast']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_role">User Role</label>
            <input type="text" class="form-control" id="user_role" name="user_role" value="<?php echo htmlspecialchars($user['role']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_email">User Email</label>
            <input type="email" class="form-control" id="user_email" name="user_email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_cnic">User CNIC</label>
            <input type="text" class="form-control" id="user_cnic" name="user_cnic" value="<?php echo htmlspecialchars($user['cnic']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_phone">User Phone</label>
            <input type="text" class="form-control" id="user_phone" name="user_phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
        </div>
        <div class="form-group">
            <label for="user_image">User Image</label>
            <input type="file" class="form-control-file" id="user_image" name="user_image">
        </div>
            <div class="form-group">
            <small class="form-text text-muted">Current Image: <img src="<?php echo htmlspecialchars($user['image']); ?>" alt="User Image" style="width: 50px; height: auto;"></small>
        </div>
        <div class="form-group">
            <label for="user_password">Password</label>
            <input type="password" class="form-control" id="user_password" name="user_password" placeholder="Leave blank to keep current password">
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-primary">Update User</button>
            <a href="../user.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php
// Close the connection
$conn->close();
include "footer.php";
?>
