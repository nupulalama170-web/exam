<?php 
require 'connect.php';
 
 $pro_id = intval($_GET['id'] ?? 0);
 
 $stmt = $pdo->prepare('SELECT pro_id, pro_name FROM pro WHERE pro_id = ?');
 $stmt->execute([$pro_id]);
 $row = $stmt->fetch();
 
 if (!$row) {
     header('Location: index.php');
     exit;
 }
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $stmt = $pdo->prepare('DELETE FROM pro WHERE pro_id = ?');
     $stmt->execute([$pro_id]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <!DOCTYPE html>
 <html>
 <head>
     <title>Delete</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>Delete</h1>
 
     <p>Delete <?php echo htmlspecialchars($row['pro_name']); ?>?</p>
 
     <form action="delete.php?id=<?php echo (int) $pro_id; ?>" method="post">
         <button type="submit">Yes, delete</button>
         <a href="index.php">Cancel</a>
     </form>
 </body>
 </html> 