<style>
.grid {
  display: grid;
  grid-template-columns: repeat(5, 120px);
  gap: 15px;
  padding: 20px;
}

.slot {
  border-radius: 10px;
  padding: 15px;
  text-align: center;
  color: white;
  font-weight: bold;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  transition: 0.3s;
}

.slot:hover {
  transform: scale(1.05);
}

.green { background: #28a745; }
.yellow { background: #ffc107; color: black; }
.red { background: #dc3545; }
</style>
<h2 style="text-align:center; margin-top:20px;">
  🏭 Warehouse Map
</h2>
<div style="display:flex; justify-content:center; gap:15px; margin:20px;">
  <span style="background:#28a745;padding:6px 12px;color:white;border-radius:5px;">High Stock</span>
  <span style="background:#ffc107;padding:6px 12px;border-radius:5px;margin-left:10px;">Low Stock</span>
  <span style="background:#dc3545;padding:6px 12px;color:white;border-radius:5px;margin-left:10px;">Out of Stock</span>
</div>
<div class="grid">
<?php
require_once(__DIR__ . '/inc/config/db.php');

$sql = "SELECT itemName, stock, location FROM item";
$result = $conn->query($sql);

while($row = $result->fetch(PDO::FETCH_ASSOC)) {

    $color = "green";

    if($row['stock'] == 0){
        $color = "red";
    } elseif($row['stock'] < 20){
        $color = "yellow";
    }

    echo "<div class='slot $color'>
        <div><strong>{$row['location']}</strong></div>
        <div>{$row['itemName']}</div>
        <div>Stock: {$row['stock']}</div>
      </div>";
}
?>
</div>