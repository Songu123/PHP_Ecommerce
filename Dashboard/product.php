<?php
require "config/database.php";

$sql = "SELECT * FROM products ORDER BY id DESC LIMIT 12";
$stmt = $conn->prepare($sql);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($products as $p){
    echo '<div class="boxsp mr">
            <div class="row img"><img src="./'.$p['image'].'" alt=""></div>
            <p>$<span>'.$p['price'].'</span></p>
            <a href="#">'.$p['name'].'</a>
            <input type="number" name="soluong" min="1" max="10" value="1">
            <button>Đặt hàng</button>
          </div>';
}
?>
