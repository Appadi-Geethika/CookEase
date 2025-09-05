<?php
include 'db.php';

$category = isset($_GET['type']) ? $_GET['type'] : '';

// Check if category is passed
if ($category == '') {
    echo "No category selected.";
    exit;
}

// Fetch recipes of selected category
$sql = "SELECT * FROM recipes WHERE category = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $category);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($category); ?> Recipes - CookEase</title>
    <style>
        body {
            font-family: Arial;
            background-color: #fff8f0;
            padding: 20px;
        }
        .recipe-box {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 15px;
            width: 30%;
            float: left;
            background-color: #f9f9f9;
            border-radius: 10px;
        }
        .recipe-box img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .recipe-box h3 {
            margin-top: 10px;
        }
        .btn {
            background-color: #ff8c00;
            color: white;
            padding: 10px;
            display: inline-block;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h2><?php echo htmlspecialchars($category); ?> Recipes</h2>

<div class="recipe-list">
<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        ?>
        <div class="recipe-box">
            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <h3><?php echo $row['name']; ?></h3>
            <a class="btn" href="recipe.php?id=<?php echo $row['id']; ?>">View Recipe</a>
        </div>
        <?php
    }
} else {
    echo "No recipes found in this category.";
}
?>
</div>

</body>
</html>