<?php
$servername = "localhost";
$username = "root";   // change if needed
$password = "";       // change if needed
$dbname = "employee_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$action = $_REQUEST['action'] ?? '';

if ($action == 'save') {
    $id = $_POST['id'];
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];

    if ($id) {
        $sql = "UPDATE employees SET firstname='$firstName', lastname='$lastName', email='$email' WHERE id=$id";
        echo $conn->query($sql) ? "Employee updated successfully" : "Error: " . $conn->error;
    } else {
        $sql = "INSERT INTO employees (firstname, lastname, email) VALUES ('$firstName', '$lastName', '$email')";
        echo $conn->query($sql) ? "Employee added successfully" : "Error: " . $conn->error;
    }
}

elseif ($action == 'delete') {
    $id = $_POST['id'];
    $sql = "DELETE FROM employees WHERE id=$id";
    echo $conn->query($sql) ? "Employee deleted successfully" : "Error: " . $conn->error;
}

elseif ($action == 'list') {
    $result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
    $employees = [];
    while ($row = $result->fetch_assoc()) {
        $employees[] = $row;
    }
    echo json_encode($employees);
}

$conn->close();
?>