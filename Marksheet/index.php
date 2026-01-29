<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <title>Marksheet Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        label {
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 5px 0 15px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Student Marksheet</h2>
        <form action="result.php" method="POST">
            <label>Name:</label>
            <input type="text" name="name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Class:</label>
            <input type="text" name="class" required>

            <label>Subject 1 Marks:</label>
            <input type="number" name="subject1" min="0" max="100" required>

            <label>Subject 2 Marks:</label>
            <input type="number" name="subject2" min="0" max="100" required>

            <label>Subject 3 Marks:</label>
            <input type="number" name="subject3" min="0" max="100" required>

            <label>Subject 4 Marks:</label>
            <input type="number" name="subject4" min="0" max="100" required>

            <label>Subject 5 Marks:</label>
            <input type="number" name="subject5" min="0" max="100" required>

            <label>Subject 6 Marks:</label>
            <input type="number" name="subject6" min="0" max="100" required>

            <label>Subject 7 Marks:</label>
            <input type="number" name="subject7" min="0" max="100" required>

            <input type="submit" value="Generate Marksheet">
        </form>
    </div>
</body>
</html>