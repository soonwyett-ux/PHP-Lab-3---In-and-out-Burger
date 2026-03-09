<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM menu_items ORDER BY category, name");
?>
<!DOCTYPE html>
<html>
<head>
<title>In-N-Out Burger Menu</title>
<style>
body {
    background-color: #fff;
    font-family: Arial;
}

h1 {
    color: red;
    text-align: center;
}

p {
    text-align: center;
}

table {
    border: 1px solid black;
    width: 80%;
    margin: 20px auto;
    border-collapse: collapse;
}

th {
    background-color: red;
    color: white;
    padding: 8px;
    border: 1px solid black;
}

td {
    padding: 8px;
    border: 1px solid black;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

a {
    color: red;
}
</style>
</head>
<body>

<h1>In-N-Out Burger Menu</h1>
<p>Welcome! Here are our menu items.</p>
<p><a href="admin.php">Go to Admin Page</a></p>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Description</th>
        <th>Calories</th>
        <th>Available</th>
    </tr>

<?php
while($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>$<?php echo $row['price']; ?></td>
        <td><?php echo $row['description']; ?></td>
        <td><?php echo $row['calories']; ?></td>
        <td><?php if($row['available'] == 1) { echo "Yes"; } else { echo "No"; } ?></td>
    </tr>
<?php
}
?>

</table>

</body>
</html>
