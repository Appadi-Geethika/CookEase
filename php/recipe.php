<?php
include 'db.php';

$recipe_id = isset($_GET['id']) ? $_GET['id'] : '';

if ($recipe_id == '') {
    echo "Recipe not found.";
    exit;
}

$sql = "SELECT * FROM recipes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $recipe_id);
$stmt->execute();
$result = $stmt->get_result();
$recipe = $result->fetch_assoc();

if (!$recipe) {
    echo "Recipe does not exist.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($recipe['name']); ?> - CookEase</title>
    <style>
        body {
            font-family: Arial;
            background-color: #fff8f0;
            padding: 20px;
        }
        .recipe-container {
            max-width: 800px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        img {
            width: 100%;
            border-radius: 10px;
        }
        h2 {
            color: #ff8c00;
        }
        .section {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="recipe-container">
    <h2><?php echo $recipe['name']; ?></h2>
    <img src="<?php echo $recipe['image']; ?>" alt="<?php echo $recipe['name']; ?>">

    <div class="section">
        <h3>Ingredients:</h3>
        <p><?php echo nl2br($recipe['ingredients']); ?></p>
    </div>

    <div class="section">
        <h3>Method:</h3>
        <p><?php echo nl2br($recipe['method']); ?></p>
    </div>
</div>

</body>
</html>