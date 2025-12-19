<?php include 'includes/header.php' ?>
<h2>Add Students:</h2><br>
<style> 

form input[type="text"],
form input[type="email"] {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 4px;
}
    form button {
    width: 100%;
    padding: 10px;
    background-color: #323232ff;
    color: white;
    border: none;
    border-radius: 4px;
    font-size: 15px;
    cursor: pointer;
}

form button:hover {
    background-color: #060114ff;
}
</style>

<form method="post">
    Name: <input type="text" placeholder="Enter name" name="name"><br><br>
    Email: <input type="email" placeholder="Enter email" name="email"><br><br>
    Skills: <input type="text" placeholder="Enter skills (comma-separated)" name="skills"><br><br>
    <button type="submit">Save</button>
</form>
<?php
if ($_POST) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $skills = trim($_POST['skills']);

    if ($name == "" || $email == "" || $skills == "") {
        echo "<span style='color:red;'>All fields are required.</span>";
    } else {

        $skillArray = explode(",", $skills);

        $data = $name . "|" . $email . "|" . implode(",", $skillArray) . "\n";

        file_put_contents("students.txt", $data, FILE_APPEND);

        echo "Student added successfully.";
    }
}
?>
<?php include 'includes/footer.php' ?>  