<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lab 5a Q2</title>
    <style>
        table {
            border: 2px solid black;
            border-collapse: separate;
            border-spacing: 2px;
        }
        th, td {
            border: 2px solid black;
            padding: 4px 10px;
            text-align: left;
        }
        th {
            font-size: 20px;
        }
        td {
            font-size: 18px;
        }
    </style>
</head>
<body>

<?php
$students = [
    [
        'name' => 'Alice',
        'program' => 'BIP',
        'age' => 21
    ],
    [
        'name' => 'Bob',
        'program' => 'BIS',
        'age' => 20
    ],
    [
        'name' => 'Raju',
        'program' => 'BIT',
        'age' => 22
    ]
];
?>

<table>
    <tr>
        <th>Name</th>
        <th>Program</th>
        <th>Age</th>
    </tr>
    <?php foreach ($students as $student): ?>
        <tr>
            <td><?php echo $student['name']; ?></td>
            <td><?php echo $student['program']; ?></td>
            <td><?php echo $student['age']; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>