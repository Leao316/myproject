<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dynamic Table</title>
  <style>
    table {
      width: 100%;
      font-family: Arial, sans-serif;
    }
    th, td {
      border: 1px solidrgb(99, 57, 57);
      text-align: left;
      padding: 20px;
    }
    th {
      background-color:red;
      color: white;
    }
    tr:nth-child(even) {
      background-color:rgb(216, 208, 208);
    }
    tr:hover {
      background-color: #ddd;
    }
  </style>
</head>
<body>

<?php
$products = array(
  array("name"=>"product  A", "price"=>10.50, "stock"=>12),
  array("name"=>"product  B", "price"=>5.60, "stock"=>7),
  array("name"=>"product  C", "price"=>7.00, "stock"=>5),
  array("name"=>"product: CHIPS", "price"=>15.00, "stock"=>50),
  array("name"=>"product: COCA-COLA", "price"=>20.00, "stock"=>30),
  array("name"=>"product: MAXX", "price"=>2.00, "stock"=>100),
);
?>

<table>
  <tr>
    <th>Product Name</th>
    <th>Price</th>
    <th>Stock</th>
  </tr>

  <?php foreach($products as $p): ?>
  <tr>
    <td><?= ($p["name"]) ?></td>
    <td><?= ($p["price"]) ?></td>
    <td><?= ($p["stock"]) ?></td>
  </tr>
  <?php endforeach; ?>

</table>
</body>
</html>
