<?php
require_once '../../config/constants.php';
require_once '../../includes/header.php';

if ($_POST['action'] == 'login') {
    // Simple auth - replace with proper authentication
    if ($_POST['username'] == 'admin' && $_POST['password'] == 'admin123') {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = "Invalid credentials";
    }
}
?>

<h1>Admin Dashboard</h1>
<h2>Admin Sign In</h2>

<?php if (isset($error)): ?>
    <div class="error"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST">
    <input type="hidden" name="action" value="login">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Sign In</button>
</form>

<?php require_once '../../includes/footer.php'; ?>
