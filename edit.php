<?php 
require 'connect.php';
 
 $pro_id = intval($_GET['id'] ?? 0);
 
 $stmt = $pdo->prepare('SELECT pro_id, pro_name, price FROM pro WHERE pro_id = ?');
 $stmt->execute([$pro_id]);
 $row = $stmt->fetch();
 
 if (!$row) {
     header('Location: index.php');
     exit;
 }
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $pro_name = $_POST['pro_name'];
     $price = $_POST['price'];
 
     $stmt = $pdo->prepare('UPDATE pro SET pro_name = ?, price = ? WHERE pro_id = ?');
     $stmt->execute([$pro_name, $price, $pro_id]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <!DOCTYPE html>
 <html>
 <head>
     <title>Edit</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>Edit</h1>
 
     <form action="edit.php?id=<?php echo (int) $pro_id; ?>" method="post">
         <label for="pro_name">pro_name:</label>
         <input type="text" id="pro_name" name="pro_name" value="<?php echo htmlspecialchars($row['pro_name']); ?>">
 
         <label for="price">price:</label>
         <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($row['price']); ?>">
 
         <button type="submit">Save</button>
         <a href="index.php">Back</a>
     </form>
 </body>
 </html>	 