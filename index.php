<?php 
require 'connect.php';
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $pro_name = $_POST['pro_name'];
     $price = $_POST['price'];
 
     $stmt = $pdo->prepare('INSERT INTO pro (pro_name, price) VALUES (?, ?)');
     $stmt->execute([$pro_name, $price]);
 
     header('Location: index.php');
     exit;
 }
 
 $stmt = $pdo->query('SELECT pro_id, pro_name, price FROM pro');
 $rows = $stmt->fetchAll();
 ?>
 <!DOCTYPE html>
 <html>
 <head>
     <title>pro</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>pro</h1>
 
     <form action="index.php" method="post">
         <label for="pro_name">pro_name:</label><br>
         <input type="text" id="pro_name" name="pro_name"><br>
         <label for="price">price:</label><br>
         <input type="number" id="price" name="price"><br><br>
         <button type="submit">Add</button>
     </form>
 
     <div class="cards">
         <?php foreach ($rows as $row): ?>
             <div class="card">
                 pro_id: <?php echo htmlspecialchars($row['pro_id']); ?><br>
                 pro_name: <?php echo htmlspecialchars($row['pro_name']); ?><br>
                 price: <?php echo htmlspecialchars($row['price']); ?><br>
                 <a href="edit.php?id=<?php echo (int) $row['pro_id']; ?>">Edit</a>
                 <a href="delete.php?id=<?php echo (int) $row['pro_id']; ?>">Delete</a>
             </div>
         <?php endforeach; ?>
     </div>
 </body>
 </html> 