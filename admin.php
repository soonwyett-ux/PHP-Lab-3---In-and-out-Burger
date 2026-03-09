<?php
include 'db.php';

$action = "";
if(isset($_GET['action'])) {
    $action = $_GET['action'];
}

// DELETE
if($action == "delete") {
    $id = $_GET['id'];
    $sql = "DELETE FROM menu_items WHERE id=$id";
    mysqli_query($conn, $sql);
    echo "<script>alert('Item deleted!'); window.location='admin.php';</script>";
}

// EDIT - get data
$editData = null;
if($action == "edit") {
    $id = $_GET['id'];
    $sql = "SELECT * FROM menu_items WHERE id=$id";
    $res = mysqli_query($conn, $sql);
    $editData = mysqli_fetch_assoc($res);
}

// UPDATE
if(isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $calories = $_POST['calories'];
    $available = $_POST['available'];

    $sql = "UPDATE menu_items SET name='$name', category='$category', price='$price', description='$description', calories='$calories', available='$available' WHERE id=$id";
    mysqli_query($conn, $sql);
    echo "<script>alert('Item updated!'); window.location='admin.php';</script>";
}

// INSERT
if(isset($_POST['add'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $calories = $_POST['calories'];
    $available = $_POST['available'];

    $sql = "INSERT INTO menu_items (name, category, price, description, calories, available) VALUES ('$name','$category','$price','$description','$calories','$available')";
    mysqli_query($conn, $sql);
    echo "<script>alert('Item added!'); window.location='admin.php';</script>";
}

// READ all
$result = mysqli_query($conn, "SELECT * FROM menu_items");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Page</title>
<style>
body {
    font-family: Arial;
    background-color: #fff;
}

h2 {
    color: red;
}

table {
    border: 1px solid black;
    border-collapse: collapse;
    width: 100%;
}

th, td {
    border: 1px solid black;
    padding: 6px;
}

th {
    background-color: red;
    color: white;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

input[type=text], input[type=number], select, textarea {
    width: 200px;
    padding: 4px;
}

input[type=submit] {
    background-color: red;
    color: white;
    padding: 6px 14px;
    border: none;
    cursor: pointer;
}

a {
    color: red;
}

.section {
    margin: 20px;
}
</style>
</head>
<body>

<div class="section">
<h2>In-N-Out Burger - Admin Page</h2>
<a href="index.php">Back to Menu</a>
</div>

<!-- ADD / EDIT FORM -->
<div class="section">
<?php if($editData != null) { ?>
    <h2>Edit Item</h2>
    <form method="POST" action="admin.php">
    <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
    Name: <input type="text" name="name" value="<?php echo $editData['name']; ?>"><br><br>
    Category:
    <select name="category">
        <option <?php if($editData['category']=='Burgers') echo 'selected'; ?>>Burgers</option>
        <option <?php if($editData['category']=='Sides') echo 'selected'; ?>>Sides</option>
        <option <?php if($editData['category']=='Shakes') echo 'selected'; ?>>Shakes</option>
        <option <?php if($editData['category']=='Drinks') echo 'selected'; ?>>Drinks</option>
    </select><br><br>
    Price: <input type="number" name="price" step="0.01" value="<?php echo $editData['price']; ?>"><br><br>
    Description: <textarea name="description"><?php echo $editData['description']; ?></textarea><br><br>
    Calories: <input type="number" name="calories" value="<?php echo $editData['calories']; ?>"><br><br>
    Available:
    <select name="available">
        <option value="1" <?php if($editData['available']==1) echo 'selected'; ?>>Yes</option>
        <option value="0" <?php if($editData['available']==0) echo 'selected'; ?>>No</option>
    </select><br><br>
    <input type="submit" name="update" value="Update">
    <a href="admin.php">Cancel</a>
    </form>

<?php } else { ?>
    <h2>Add New Item</h2>
    <form method="POST" action="admin.php">
    Name: <input type="text" name="name"><br><br>
    Category:
    <select name="category">
        <option>Burgers</option>
        <option>Sides</option>
        <option>Shakes</option>
        <option>Drinks</option>
    </select><br><br>
    Price: <input type="number" name="price" step="0.01"><br><br>
    Description: <textarea name="description"></textarea><br><br>
    Calories: <input type="number" name="calories"><br><br>
    Available:
    <select name="available">
        <option value="1">Yes</option>
        <option value="0">No</option>
    </select><br><br>
    <input type="submit" name="add" value="Add Item">
    </form>
<?php } ?>
</div>

<!-- TABLE -->
<div class="section">
<h2>Menu Items List</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Calories</th>
        <th>Available</th>
        <th>Action</th>
    </tr>
<?php
while($row = mysqli_fetch_assoc($result)) {
?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['category']; ?></td>
        <td>$<?php echo $row['price']; ?></td>
        <td><?php echo $row['calories']; ?></td>
        <td><?php if($row['available']==1){ echo "Yes"; } else { echo "No"; } ?></td>
        <td>
            <a href="admin.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="admin.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
<?php
}
?>
</table>
</div>

</body>
</html>
