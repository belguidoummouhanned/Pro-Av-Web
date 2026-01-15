<?php 
include 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $speciality = trim($_POST['speciality'] ?? '');
    
    if (empty($name) || empty($email) || empty($speciality)) {
        $message = 'All fields are required';
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Invalid email format';
        $messageType = 'error';
    } else {
        $conn = getConnection();
        
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM members WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $message = 'Email already registered';
            $messageType = 'error';
        } else {
            // Insert new member
            $stmt = $conn->prepare("INSERT INTO members (name, email, speciality) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $speciality);
            
            if ($stmt->execute()) {
                $message = 'Registration successful! Welcome to Robotech!';
                $messageType = 'success';
                // Clear form
                $_POST = array();
            } else {
                $message = 'Registration failed. Please try again.';
                $messageType = 'error';
            }
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Us - Robotech Club</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="page-content">
        <div class="container">
            <div class="form-wrapper">
                <h1>Join Robotech</h1>
                <p class="form-description">Fill out the form below to become a member of our robotics club</p>
                
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="join.php" class="registration-form">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="speciality">Speciality</label>
                        <select id="speciality" name="speciality" required>
                            <option value="">Select your area of interest</option>
                            <option value="Programming">Programming</option>
                            <option value="Electronics">Electronics</option>
                            <option value="Mechanical">Mechanical Design</option>
                            <option value="AI/ML">AI/Machine Learning</option>
                            <option value="IoT">Internet of Things</option>
                            <option value="General">General Interest</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Register</button>
                </form>
            </div>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
