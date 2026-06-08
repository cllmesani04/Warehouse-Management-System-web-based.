<?php
require_once(__DIR__ . '/inc/config/db.php');

$sql = "SELECT itemName, waste_quantity, item_condition 
        FROM item 
        WHERE item_condition != 'good' 
        OR waste_quantity > 0";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Waste Report</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2{
            text-align: center;
            margin-bottom: 20px;
        }

        table{
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th{
            background: #343a40;
            color: white;
            padding: 12px;
        }

        td{
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover{
            background: #f1f1f1;
        }

        .damaged{
            color: #dc3545;
            font-weight: bold;
        }

        .expired{
            color: #fd7e14;
            font-weight: bold;
        }

        .badge{
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
        }

        .red{
            background: #dc3545;
        }

        .orange{
            background: #fd7e14;
        }
    </style>
</head>

<body>

<h2>🗑 Waste & Damaged Products Report</h2>

<table>
    <tr>
        <th>Item Name</th>
        <th>Condition</th>
        <th>Waste Quantity</th>
    </tr>

<?php
while($row = $result->fetch(PDO::FETCH_ASSOC)){

    $conditionClass = '';
    $badgeClass = '';

    if($row['item_condition'] == 'Damaged'){
        $conditionClass = 'damaged';
        $badgeClass = 'red';
    } elseif($row['item_condition'] == 'expired'){
        $conditionClass = 'expired';
        $badgeClass = 'orange';
    }

    echo "
    <tr>
        <td>{$row['itemName']}</td>

        <td>
            <span class='badge $badgeClass'>
                {$row['item_condition']}
            </span>
        </td>

        <td>{$row['waste_quantity']}</td>
    </tr>";
}
?>

</table>

</body>
</html>