<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <!DOCTYPE html>
<html>
<head>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    ?>
        <div class="container">
            <?php
            $name = $_POST['name'];
            $email = $_POST['email'];
            $class = $_POST['class'];
            $marks = [];
            for ($i = 1; $i <= 7; $i++) {
                $marks[$i] = $_POST["subject$i"];
            }
            $totalMarks = 700; 
            $obtainedMarks = array_sum($marks);
            $percentage = ($obtainedMarks / $totalMarks) * 100;

            echo "<h2>Marksheet for $name</h2>";
            echo "<p>Email: $email</p>";
            echo "<p>Class: $class</p>";
            echo "<table>";
            echo "<tr><th>Subject</th><th>Marks Obtained</th></tr>";
            for ($i = 1; $i <= 7; $i++) {
                echo "<tr><td>Subject $i</td><td>{$marks[$i]}</td></tr>";
            }
            echo "</table>";
            echo "<p>Total Marks: $obtainedMarks / $totalMarks</p>";
            echo "<p>Percentage: " . number_format($percentage, 2) . "%</p>";

            if ($percentage >= 80) {
                echo "<p>Grade: A+</p>";
            } elseif ($percentage >= 70) {
                echo "<p>Grade: A</p>";
            } elseif ($percentage >= 60) {
                echo "<p>Grade: B</p>";
            } elseif ($percentage >= 50) {
                echo "<p>Grade: C</p>";
            } elseif ($percentage >= 40) {
                echo "<p>Grade: D</p>";
            } else {
                echo "<p>Grade: F</p>";
            }
        }
            ?>
        </div>
</body>
</html>
