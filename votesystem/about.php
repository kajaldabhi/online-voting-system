<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Online Voting System</title>
    <style>
         body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; color: #333; }
        .container { max-width: 1700px; margin: auto; padding: 5px 5px; }
        .section { margin-bottom: 50px; text-align: center; }
        .section h2 { color: #0044cc; }
        .image-container { display: flex; justify-content: center; align-items: center; margin-top: 20px; }
        .image-container img { width: 20%; border-radius: 10px; }
        .text { max-width: 700px; margin: auto; line-height: 1.6; }
    </style>
</head>
<body class="hold-transition skin-blue layout-top-nav">
    <div class="container">
        <div class="section">
            <h2>Our Mission</h2>
            <p class="text">We are committed to making elections secure, accessible, and transparent for everyone. Our online voting system ensures a fair and trustworthy process, empowering democracy through innovative technology.</p>
            <div class="image-container">
                <img src="images/mission.webp" alt="Secure Voting Image">
            </div>
        </div>
        <div class="section">
            <h2>Our Story</h2>
            <p class="text">Our journey began with the vision of revolutionizing the voting process. Recognizing the need for a more efficient and fraud-resistant election system, we built a platform that prioritizes security, accessibility, and user-friendliness.</p>
            <div class="image-container">
                <img src="images/story.jpeg" alt="Online Voting Evolution">
            </div>
        </div>
        <div class="section">
            <h2>Security & Transparency</h2>
            <p class="text">We use end-to-end encryption and blockchain technology to ensure votes are tamper-proof and verifiable. Our system guarantees anonymity, accuracy, and real-time monitoring, making every vote count.</p>
            <div class="image-container">
                <img src="images/security.jpeg" alt="Secure and Transparent Voting">
            </div>
        </div>
    </div>
</body>

<?php include 'includes/footer.php'; ?>