<?php
// db.php - Database Connection
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'bookshop';
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!-- index.php - Home Page -->
<?php include('db.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Bookshop</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Welcome to the Online Bookshop</h1>
    <div class="book-list">
        <?php
        $result = $conn->query("SELECT * FROM books");
        while ($row = $result->fetch_assoc()) {
            echo "<div class='book'>";
            echo "<img src='images/" . $row['image'] . "' width='100'>";
            echo "<h3>" . $row['title'] . "</h3>";
            echo "<p>$" . $row['price'] . "</p>";
            echo "<a href='book.php?id=" . $row['id'] . "'>View Details</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>

<!-- book.php - Book Details -->
<?php include('db.php'); ?>
<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM books WHERE id=$id");
$book = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $book['title']; ?></title>
</head>
<body>
    <h2><?php echo $book['title']; ?></h2>
    <img src='images/<?php echo $book['image']; ?>' width='200'>
    <p><?php echo $book['description']; ?></p>
    <p>Price: $<?php echo $book['price']; ?></p>
    <a href='cart.php?id=<?php echo $book['id']; ?>'>Add to Cart</a>
</body>
</html>

<!-- cart.php - Shopping Cart System -->
<?php session_start(); ?>
<?php include('db.php'); ?>
<?php
if (isset($_GET['id'])) {
    $_SESSION['cart'][] = $_GET['id'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
</head>
<body>
    <h1>Your Cart</h1>
    <?php
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $id) {
            $result = $conn->query("SELECT * FROM books WHERE id=$id");
            $book = $result->fetch_assoc();
            echo "<p>{$book['title']} - \${$book['price']}</p>";
        }
    } else {
        echo "<p>Cart is empty</p>";
    }
    ?>
    <a href='index.php'>Continue Shopping</a>
</body>
</html>
