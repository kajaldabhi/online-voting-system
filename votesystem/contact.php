
<?php include 'includes/session.php'; ?>
<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Online Voting System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f8ff;
        }
       
        h2 {
            text-align: center;
            color: #0056b3;
        }
        h3 {
            text-align: center;
            color: #003366;
        }
        p {
            text-align: center;
            color: #444;
        }
        .contact-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .contact-form input, .contact-form textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #0056b3;
            border-radius: 5px;
        }
        .contact-form button {
            background-color: #0056b3;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .contact-form button:hover {
            background-color: #003366;
        }
        .contact-info {
            margin-top: 20px;
            text-align: center;
            color: #0056b3;
        }
        .faq {
            margin-top: 30px;
            text-align: center;
        }
        .faq ul {
            list-style: none;
            padding: 0;
        }
        .faq ul li {
            background: #dceaff;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        .whatsapp {
            text-align: center;
            margin-top: 20px;
        }
        .whatsapp a {
            color: #0056b3;
            font-weight: bold;
            text-decoration: none;
            font-size: 18px;
        }
    </style>
</head>

<body class="hold-transition skin-blue layout-top-nav">

<div class="container">
    <h2>Contact Us - Online Voting System</h2>
    
    <h3>Have Questions? We’re Here to Help!</h3>
    <p>Whether you need assistance with voter registration, security concerns, or technical support, our team is ready to assist you. Just drop us a message, and we’ll get back to you as soon as possible.</p>

    <form class="contact-form" method="POST">
    <input type="text" name="name" placeholder="Your Name" required>
    <input type="email" name="email" placeholder="Your Email" required>
    <input type="tel" name="phone" placeholder="Your Mobile Number" required>
    <textarea name="message" rows="4" placeholder="Your Message" required></textarea>
    <button type="submit" name="submit">📩 Send Your Message</button>
</form>


    <div class="contact-info">
        <p><strong>📧 Support Email:</strong> kajaldabhi575@gmail.com</p>
        <p><strong>📞 Phone:</strong> +916353306077 </p>
        <p><strong>📍 Address:</strong> Navarangpura, Ahmedabad, Gujarat, India</p>
    </div>

    <div class="faq">
        <h3>Frequently Asked Questions</h3>
        <ul>
            <li><strong>🔹 How do I register to vote?</strong> - Visit our registration page and follow the simple steps.</li>
            <li><strong>🔹 Is my vote secure?</strong> - Yes! We use advanced encryption to keep your data safe.</li>
            <li><strong>🔹 When will I get a response?</strong> - Our team responds within 24-48 hours on business days.</li>
        </ul>
    </div>

    <div class="whatsapp">
        <p>Need quick assistance? Chat with us on <a href="https://wa.me/916353306077" target="_blank">WhatsApp 📱</a></p>
    </div>
</div>

</body>
</html>

<?php include 'includes/footer.php'; ?>


<?php
//session_start();
//include 'includes/conn.php'; // Include database connection

if(isset($_POST['submit'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $message = trim($_POST['message']);

    // Check if fields are empty
    if(empty($name) || empty($email) || empty($phone) || empty($message)){
        $_SESSION['error'] = 'All fields are required!';
    } 
    else {
        // Prepare and bind statement to prevent SQL injection
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $message); // "ssss" means 4 strings

        if($stmt->execute()){
            $_SESSION['success'] = 'Your message has been sent successfully!';
        } else {
            $_SESSION['error'] = 'Something went wrong. Please try again!';
        }

        $stmt->close();
    }
}
else {
    $_SESSION['error'] = 'Please submit the form first!';
}

// Redirect back to Contact Us page
//header('location: contact.php');
exit();
?>


<?php
session_start();
if(isset($_SESSION['success'])){
    echo "<div style='color: green; text-align: center; font-weight: bold;'>" . $_SESSION['success'] . "</div>";
    unset($_SESSION['success']); // Remove message after displaying
}
if(isset($_SESSION['error'])){
    echo "<div style='color: red; text-align: center; font-weight: bold;'>" . $_SESSION['error'] . "</div>";
    unset($_SESSION['error']); // Remove message after displaying
}
?>



