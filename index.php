<?php
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user'])) {
    echo "<script>
            alert('You must log in first!');
            window.location.href = 'login.php';
          </script>";
    exit();
}

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>CASIO-Style Scientific Calculator</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="style.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

</head>
<body>

<div class="calculator container p-3 mt-4 shadow-sm rounded">

    <!-- Header -->
    <div class="col-12 justify-content-between align-items-center mb-3">
        <h4 class="mb-0 text-center">Scientific Calculator</h4> <br>
        <div class = "col-12 align-items-center">
            <button id="degBtn" class="btn btn-sm btn-warning me-2" onclick="toggleDeg()">DEG</button>
            <a href="logout.php" class="btn btn-sm btn-dark ">Logout</a>
        </div>
    </div>

    <!-- Display -->
    <input type="text" id="display" class="form-control mb-3" placeholder="Enter calculation" readonly>

    <!-- Buttons -->
    <div class="buttons grid mb-3">
        <!-- Row 1 -->
        <button class="btn btn-light" onclick="clearDisplay()">C</button>
        <button class="btn btn-light" onclick="backspace()">⌫</button>
        <button class="btn btn-light" onclick="press('(')">(</button>
        <button class="btn btn-light" onclick="press(')')">)</button>
        <button class="btn btn-light" onclick="press('/')">÷</button>

        <!-- Row 2 -->
        <button class="btn btn-light" onclick="press('7')">7</button>
        <button class="btn btn-light" onclick="press('8')">8</button>
        <button class="btn btn-light" onclick="press('9')">9</button>
        <button class="btn btn-light" onclick="press('*')">×</button>
        <button class="btn btn-light" onclick="press('%')">%</button>

        <!-- Row 3 -->
        <button class="btn btn-light" onclick="press('4')">4</button>
        <button class="btn btn-light" onclick="press('5')">5</button>
        <button class="btn btn-light" onclick="press('6')">6</button>
        <button class="btn btn-light" onclick="press('-')">−</button>
        <button class="btn btn-light" onclick="press('^')">xʸ</button>

        <!-- Row 4 -->
        <button class="btn btn-light" onclick="press('1')">1</button>
        <button class="btn btn-light" onclick="press('2')">2</button>
        <button class="btn btn-light" onclick="press('3')">3</button>
        <button class="btn btn-light" onclick="press('+')">+</button>
        <button class="btn btn-light" onclick="press('!')">n!</button>

        <!-- Row 5 -->
        <button class="btn btn-light" onclick="press('0')">0</button>
        <button class="btn btn-light" onclick="press('.')">.</button>
        <button class="btn btn-light" onclick="press('pi')">π</button>
        <button class="btn btn-light" onclick="press('e')">e</button>
        <button class="btn btn-success" onclick="calculate()">=</button>

        <!-- Row 6 -->
        <button class="btn btn-light" onclick="press('sin(')">sin</button>
        <button class="btn btn-light" onclick="press('cos(')">cos</button>
        <button class="btn btn-light" onclick="press('tan(')">tan</button>
        <button class="btn btn-light" onclick="press('log(')">log</button>
        <button class="btn btn-light" onclick="press('ln(')">ln</button>

        <button class="btn btn-light" onclick="press('sqrt(')">√</button>
        <button class="btn btn-light" onclick="press('1/')">1/x</button>
        <button class="btn btn-light" onclick="press('abs(')">abs</button>
        <button class="btn btn-light" onclick="press('exp(')">exp</button>
    </div>

    <div class="d-flex gap-2 mb-4">
        <button class="btn btn-primary" onclick="downloadPDF()">Download History PDF</button>
        <button class="btn btn-danger" onclick="clearHistory()">Clear History</button>
    </div>

</div>

<script src="script.js"></script>
</body>
</html>