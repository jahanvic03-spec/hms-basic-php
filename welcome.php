<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Healthcare - Login</title>
        <link rel="stylesheet" href="styles.css">
</head>
<body>

<header>Healthcare</header>

<main>
    <h2>User Login</h2>
    <p class="intro">
        Welcome to Healthcare. Please log in to access your account, or register if you don’t have one yet.
    </p>

    <form method="post" action="login.php" autocomplete="off">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus />

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required />

        <button type="submit">Login</button>
    </form>

    <div class="links-container">
        <!-- User registration link -->
        <a href="register.php" title="Register as a new user">Register</a> |

        <!-- Admin login and registration links -->
        <a href="admin_login.php" title="Admin login">Admin Login</a> |
        <a href="admin_register.php" title="Register as admin">Admin Register</a>
    </div>
</main>

<footer>
    &copy; <?php echo date("Y"); ?> Healthcare. All rights reserved.
</footer>

</body>
</html>
