<?php
include '../includes/header.php';
include '../db/connection.php';

$message = "";

if (isset($_POST['login'])) {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            
            // Redirect to vote page
            echo "<script>window.location.href='vote.php';</script>";
            exit();
        } else {
            $message = "<div class='alert alert-danger'>Invalid password!</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>User not found!</div>";
    }
}
?>

<div class="form-container mt-5">
    <h3 class="text-center mb-4">User Login</h3>
    <?php echo $message; ?>
    <form action="" method="POST">
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" required>
        </div>
        <div class="d-grid">
            <button type="submit" name="login" class="btn btn-primary">Login</button>
        </div>
        <p class="text-center mt-3">Don't have an account? <a href="register.php">Register</a></p>
    </form>
</div>

<?php include '../includes/footer.php'; ?>
