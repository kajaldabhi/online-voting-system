<?php
// Database connection
$host = "localhost"; // Change if needed
$user = "root"; // Your DB username
$password = ""; // Your DB password
$database = "voting_system"; // Your DB name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get the candidate with the highest votes
$sql = "SELECT name, votes FROM candidates ORDER BY votes DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $winner = $result->fetch_assoc();
    echo "<h1>Winner: " . $winner['name'] . "</h1>";
    echo "<p>Votes: " . $winner['votes'] . "</p>";
} else {
    echo "<h1>No votes have been cast yet.</h1>";
}

// Close connection
$conn->close();
?>
                              