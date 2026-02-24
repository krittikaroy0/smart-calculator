let isDeg = true;

// --------------------------
// Toggle DEG/RAD
// --------------------------
function toggleDeg() {
    isDeg = !isDeg;
    document.getElementById("degBtn").innerText = isDeg ? "DEG" : "RAD";
}

// --------------------------
// Input Handling
// --------------------------
function press(value) {
    const display = document.getElementById("display");
    if (display.value.includes("=")) display.value = ""; // New input after result
    display.value += value;
}

function clearDisplay() {
    document.getElementById("display").value = "";
}

function backspace() {
    const display = document.getElementById("display");
    display.value = display.value.slice(0, -1);
}

// --------------------------
// Factorial
// --------------------------
function factorial(n) {
    if (n < 0) {
        alert("Factorial of negative number is undefined");
        return NaN;
    }
    return n <= 1 ? 1 : n * factorial(n - 1);
}

// --------------------------
// DEG to RAD
// --------------------------
const deg2rad = (x) => isDeg ? x * Math.PI / 180 : x;

// --------------------------
// Calculation
// --------------------------
function calculate() {
    let expression = document.getElementById("display").value;

    try {
        let expEval = expression
            .replace(/÷/g, '/')
            .replace(/×/g, '*')
            .replace(/\^/g, '**')
            .replace(/pi/g, Math.PI)
            .replace(/e/g, Math.E);

        expEval = expEval
            .replace(/sin\(([^)]+)\)/g, (_, n) => `Math.sin(${deg2rad(eval(n))})`)
            .replace(/cos\(([^)]+)\)/g, (_, n) => `Math.cos(${deg2rad(eval(n))})`)
            .replace(/tan\(([^)]+)\)/g, (_, n) => `Math.tan(${deg2rad(eval(n))})`)
            .replace(/log\(([^)]+)\)/g, (_, n) => `Math.log10(${n})`)
            .replace(/ln\(([^)]+)\)/g, (_, n) => `Math.log(${n})`)
            .replace(/sqrt\(([^)]+)\)/g, (_, n) => `Math.sqrt(${n})`)
            .replace(/(\d+)!/g, (_, n) => factorial(Number(n)))
            .replace(/abs\(([^)]+)\)/g, (_, n) => `Math.abs(${n})`)
            .replace(/exp\(([^)]+)\)/g, (_, n) => `Math.exp(${n})`)
            .replace(/1\/\(/g, '(1/');

        const result = eval(expEval);

        if (result === undefined || result === null || isNaN(result)) {
            alert("Invalid calculation!");
            return;
        }

        document.getElementById("display").value = `${expression} = ${result}`;

        saveHistory(expression, result);

    } catch (error) {
        alert("Error in calculation: " + error.message);
    }
}

// --------------------------
// History
// --------------------------
function saveHistory(exp, res) {
    fetch("save.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `exp=${encodeURIComponent(exp)}&res=${encodeURIComponent(res)}`
    }).catch(() => alert("Failed to save history"));
}

function clearHistory() {
    fetch("clear.php")
        .then(() => location.reload())
        .catch(() => alert("Failed to clear history"));
}

// --------------------------
// Download PDF
// --------------------------
function downloadPDF() {
    try {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        doc.setFontSize(16);
        doc.text("Calculator History", 20, 20);

        const lines = document.querySelectorAll("#history div");
        let y = 40;
        lines.forEach(div => {
            doc.text(div.innerText, 20, y);
            y += 10;
        });

        doc.save("calculator-history.pdf");
    } catch (error) {
        alert("Failed to generate PDF: " + error.message);
    }
}

// --------------------------
// Keyboard Support
// --------------------------
document.addEventListener("keydown", function(e) {
    const allowedKeys = "0123456789+-*/().";
    if (allowedKeys.includes(e.key)) press(e.key);
    if (e.key === "Enter") calculate();
    if (e.key === "Backspace") backspace();
});