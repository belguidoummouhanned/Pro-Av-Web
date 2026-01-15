<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Robotech Club</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="page-content">
        <div class="container">
            <h1>Our Projects</h1>
            
            <div class="projects-grid">
                <div class="project-card">
                    <h3>Autonomous Robot</h3>
                    <p class="project-status">In Progress</p>
                    <p>Developing a self-navigating robot using sensors and AI algorithms for obstacle detection and path planning.</p>
                </div>

                <div class="project-card">
                    <h3>Robotic Arm</h3>
                    <p class="project-status">Completed</p>
                    <p>6-axis robotic arm controlled via custom software interface for precise object manipulation.</p>
                </div>

                <div class="project-card">
                    <h3>Line Following Robot</h3>
                    <p class="project-status">Completed</p>
                    <p>Competition-ready robot that follows track lines using infrared sensors and PID control.</p>
                </div>

                <div class="project-card">
                    <h3>Drone Project</h3>
                    <p class="project-status">Planning</p>
                    <p>Custom-built quadcopter with autonomous flight capabilities and aerial photography features.</p>
                </div>

                <div class="project-card">
                    <h3>Smart Home System</h3>
                    <p class="project-status">In Progress</p>
                    <p>IoT-based home automation system with voice control and mobile app integration.</p>
                </div>

                <div class="project-card">
                    <h3>Battle Bot</h3>
                    <p class="project-status">Completed</p>
                    <p>Combat robot designed for inter-college robotics battles with weapon systems and armor.</p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
