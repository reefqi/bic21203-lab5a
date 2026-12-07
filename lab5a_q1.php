<!DOCTYPE html>
<html lang="en">
<head>
    <title>Lab 5a Q1</title>
    <style>
        table, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <?php 
        $name = "Muhammad Haiqal Rifqi Bin Mohd Hanafi";
        $matric_number = "CI240097"; 
        $course = "Bachelor of Computer Science (Multimedia Computing)";
        $year_of_study = "Year 3";
        $address = "Skudai, Johor";
    ?>

    <table>
        <tr>
            <td><strong>Name</strong></td>
            <td><?php echo $name; ?></td> 
        </tr>
        <tr>
            <td><strong>Matric number</strong></td>
            <td><?php echo $matric_number; ?></td> 
        </tr>
        <tr>
            <td><strong>Course</strong></td>
            <td><?php echo $course; ?></td> 
        </tr>
        <tr>
            <td><strong>Year of study</strong></td>
            <td><?php echo $year_of_study; ?></td> 
        </tr>
        <tr>
            <td><strong>Address</strong></td>
            <td><?php echo $address; ?></td> 
        </tr>
    </table>
</body>
</html>