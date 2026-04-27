<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COPY MGMT</title>
</head>

<body>

    <form action="" method="POST">
        <label> Copy Name </label>
        <input type="text" name="copy_Name" required><br></br>

        <label> Page No </label>
        <input type="number" name="page_no" required><br></br>

        <label> Marks </label>
        <input type="number" name="mark" required><br></br>

        <input type="submit" name="Register" value="Register">
    </form>

    <?php
    if (isset($_POST['Register'])) {
        include 'db.php';

        $Copy_Name = $_POST['copy_Name'];
        $Page_No = $_POST['page_no'];
        $Marks = $_POST['mark'];

        $query = "INSERT INTO students (Copy_Name, Page_No, Marks) VALUES ('$Copy_Name', '$Page_No', '$Marks')";
        $run = mysqli_query($conn, $query);
        if ($run) {
            echo "You are registered successfully";
        } else {
            echo mysqli_error($conn);
        }
    }
    ?>

</body>

</html>