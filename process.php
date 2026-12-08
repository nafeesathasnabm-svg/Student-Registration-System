<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $registration_id = "REG-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));

    $fullname = htmlspecialchars($_POST['fullname'] ?? '');
    $usn = htmlspecialchars($_POST['usn'] ?? '');
    $dob = htmlspecialchars($_POST['dob'] ?? '');
    $gender = htmlspecialchars($_POST['gender'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $address = htmlspecialchars($_POST['address'] ?? '');
    $college = htmlspecialchars($_POST['college'] ?? '');
    $department = htmlspecialchars($_POST['department'] ?? '');
    $semester = htmlspecialchars($_POST['semester'] ?? '');
    $skills = htmlspecialchars($_POST['skills'] ?? '');

    $hobbies = isset($_POST['hobbies'])
        ? implode(", ", array_map('htmlspecialchars', $_POST['hobbies']))
        : "Not specified";

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registration Successful</title>

<style>

* {
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #111111;
    padding: 30px 15px;
    margin: 0;
}

.result-container {
    max-width: 750px;
    margin: auto;
    background: #ffffff;
    padding: 35px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(255,255,255,0.08);
}

h1 {
    text-align: center;
    color: #111111;
    font-size: 32px;
}

.success {
    text-align: center;
    color: #333333;
    font-size: 18px;
    margin: 20px 0;
}

.registration-id {
    text-align: center;
    background: #eeeeee;
    padding: 15px;
    border: 1px solid #cccccc;
    border-radius: 6px;
    color: #111111;
    font-weight: bold;
    margin: 20px 0;
}

h3 {
    color: #111111;
    margin-top: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #cccccc;
    font-size: 16px;
    overflow-wrap: anywhere;
}

td:first-child {
    font-weight: bold;
    color: #111111;
    width: 35%;
}

.buttons {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 30px;
    flex-wrap: wrap;
}

button, .back {
    padding: 13px 25px;
    border: 1px solid #111111;
    border-radius: 5px;
    background: #111111;
    color: white;
    text-decoration: none;
    font-size: 15px;
    cursor: pointer;
}

.back {
    background: white;
    color: #111111;
}

button:hover, .back:hover {
    background: #444444;
    color: white;
}

footer {
    text-align: center;
    color: #777777;
    margin-top: 25px;
    font-size: 13px;
}

@media print {

    body {
        background: white;
        padding: 0;
    }

    .result-container {
        box-shadow: none;
    }

    .buttons {
        display: none;
    }

}

@media (max-width: 500px) {

    .result-container {
        padding: 20px;
    }

    h1 {
        font-size: 25px;
    }

    td {
        font-size: 14px;
        padding: 10px;
    }

}

</style>

</head>

<body>

<div class="result-container">

    <h1>Registration Successful!</h1>

    <p class="success">
        Your registration has been submitted successfully!
    </p>

    <div class="registration-id">
        Registration Number: <?php echo $registration_id; ?>
    </div>

    <h3>Student Registration Details</h3>

    <table>

        <tr>
            <td>Full Name</td>
            <td><?php echo $fullname; ?></td>
        </tr>

        <tr>
            <td>USN</td>
            <td><?php echo $usn; ?></td>
        </tr>

        <tr>
            <td>Date of Birth</td>
            <td><?php echo $dob; ?></td>
        </tr>

        <tr>
            <td>Gender</td>
            <td><?php echo $gender; ?></td>
        </tr>

        <tr>
            <td>Email</td>
            <td><?php echo $email; ?></td>
        </tr>

        <tr>
            <td>Phone</td>
            <td><?php echo $phone; ?></td>
        </tr>

        <tr>
            <td>Address</td>
            <td><?php echo nl2br($address); ?></td>
        </tr>

        <tr>
            <td>College</td>
            <td><?php echo $college; ?></td>
        </tr>

        <tr>
            <td>Department</td>
            <td><?php echo $department; ?></td>
        </tr>

        <tr>
            <td>Semester</td>
            <td><?php echo $semester; ?></td>
        </tr>

        <tr>
            <td>Skills</td>
            <td><?php echo $skills; ?></td>
        </tr>

        <tr>
            <td>Hobbies</td>
            <td><?php echo $hobbies; ?></td>
        </tr>

    </table>

    <div class="buttons">

        <button onclick="window.print()">
            Print Details
        </button>

        <a href="index.html" class="back">
            Back to Registration
        </a>

    </div>

    <footer>
        Student Online Registration System
    </footer>

</div>

</body>
</html>