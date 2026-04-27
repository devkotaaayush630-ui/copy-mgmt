<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Copy Mgmt</title>
</head>
<body>

<h1>Welcome to Copy Mgmt using PHP</h1>
<a href="add_copy.php">ADD STUDENT</a>

<table border="1" cellpadding="10">
<tr> 
    <th>S.No</th>
    <th>Copy Name</th>
    <th>Page No</th>
    <th>Marks</th>
</tr>

<?php
include 'db.php';

$query = "SELECT * FROM students";
$run = mysqli_query($conn, $query);

$sn = 1;

while ($row = mysqli_fetch_assoc($run)) {
?>
<tr>
    <td><?php echo $sn++; ?></td>
    <td><?php echo $row["Copy_Name"]; ?></td>
    <td><?php echo $row["Page_No"]; ?></td>
    <td><?php echo $row["Marks"]; ?></td>
</tr>
<?php
}
?>

</table>

</body>
</html>