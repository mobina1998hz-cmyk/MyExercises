<?php

$departments = [
    [
        "name" => "IT",
        "manager" => "Ali Ahmadi",
        "employees" => 12,
        "location" => "Floor 1"
    ],
    [
        "name" => "HR",
        "manager" => "Sara Mohammadi",
        "employees" => 8,
        "location" => "Floor 2"
    ],
    [
        "name" => "Finance",
        "manager" => "Reza Karimi",
        "employees" => 6,
        "location" => "Floor 3"
    ],
    [
        "name" => "Marketing",
        "manager" => "Maryam Hosseini",
        "employees" => 10,
        "location" => "Floor 4"
    ]
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Company Departments</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            text-align: center;
        }

        h1 {
            color: #193CB8;
            margin-top: 40px;
        }

        table {
            margin: 30px auto;
            border-collapse: collapse;
            width: 80%;
            background-color: white;
        }

        th, td {
            border: 1px solid #999;
            padding: 12px;
        }

        th {
            background-color: #193CB8;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #dddddd;
        }
    </style>

</head>

<body>

    <h1>Company Departments</h1>

    <table>

        <tr>
            <th>Department</th>
            <th>Manager</th>
            <th>Employees</th>
            <th>Location</th>
        </tr>

        <?php foreach ($departments as $department) { ?>

        <tr>
            <td><?php echo htmlspecialchars($department["name"]); ?></td>
            <td><?php echo htmlspecialchars($department["manager"]); ?></td>
            <td><?php echo htmlspecialchars($department["employees"]); ?></td>
            <td><?php echo htmlspecialchars($department["location"]); ?></td>
        </tr>

        <?php } ?>

    </table>

</body>
</html>