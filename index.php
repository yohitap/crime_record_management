<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crime Record Management System</title>

    <link rel="stylesheet" href="/assets/style.css">
</head>

<body>

    <header class="gov-header">
        <div class="gov-header-inner">

            <div class="gov-brand">
                <img src="/assets/logo.png" alt="Government Emblem" class="gov-emblem">

                <div class="gov-title-block">
                    <h1>EVERY COMPLAINT IS HEARD</h1>
                    <p class="tagline">
                        Ensuring Justice Through Digital Governance
                    </p>
                </div>
            </div>

        </div>
    </header>

    <section class="hero-section">

        <div class="hero-bg"></div>

        <div class="hero-content">

            <h2>CRIME RECORD MANAGEMENT SYSTEM</h2>

            <blockquote class="hero-quote">
                "Justice delayed is justice denied."
            </blockquote>

            <div class="hero-buttons">
                <a href="/pages/login.php" class="btn btn-primary">
                    Login
                </a>

                <a href="/pages/register.php" class="btn btn-outline">
                    Register
                </a>
            </div>

        </div>

    </section>

    <footer class="gov-footer">
        <p>
            &copy; <?php echo date('Y'); ?>
            Crime Record Management System.
        </p>
    </footer>

</body>

</html>