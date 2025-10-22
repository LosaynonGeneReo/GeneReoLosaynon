<?php
session_start();

if (!isset($_SESSION['full_name'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <nav class="navbar">
        <ul>
            <li><a href="index.html">Home</a></li>
            <li><a href="about.html">About</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="login.php">Log Out</a></li>
        </ul>
    </nav>
    
    <div class="content">
        <h1>Welcome, <?php echo $_SESSION['full_name']; ?>! Your Movies List</h1>
        
        <form id="movieForm">
            <input type="text" id="movieTitle" placeholder="Enter movie title" required>
            <button type="submit" class="btn">Add Movie</button>
        </form>
        
        <table id="moviesTable">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="moviesBody"></tbody>
        </table>
    </div>
    
    <footer>
        <p>&copy; 2025 Movie List</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>