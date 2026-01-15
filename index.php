<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robotech Club - Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="hero">
        <div class="container">
            <h1 class="hero-title">Welcome to Robotech</h1>
            <p class="hero-subtitle">Building the Future with Robotics and Technology</p>
            <a href="join.php" class="btn btn-primary">Join Our Club</a>
        </div>
    </main>

    <section class="features">
        <div class="container">
            <h2>What We Do</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🤖</div>
                    <h3>Build Robots</h3>
                    <p>Design and construct innovative robotic systems</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⚙️</div>
                    <h3>Learn Technology</h3>
                    <p>Master cutting-edge programming and engineering</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏆</div>
                    <h3>Compete</h3>
                    <p>Participate in robotics competitions</p>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
