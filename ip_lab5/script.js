let scoreElement = document.getElementById("score");
let startBtn = document.querySelector(".start-btn");
let container = document.querySelector(".container");
let score = 10;
let gameActive = false;
let computerLine = null;
let gameInterval = null;
let lineTimer = null;


let canvas = document.createElement("canvas");
canvas.width = 900;
canvas.height = 500;
canvas.style.position = "absolute";
canvas.style.top = "0";
canvas.style.left = "0";
canvas.style.pointerEvents = "none";
container.style.position = "relative";
container.style.userSelect = "none";
container.appendChild(canvas);
let ctx = canvas.getContext("2d");


let isDrawing = false;
let currentLine = []; 
let allLines = [];    

if (startBtn) {
    startBtn.addEventListener("click", startGame);
}
function startGame() {
    startBtn.textContent = "Start";

    //if (gameActive) return;
    
    if (gameInterval) clearInterval(gameInterval);
    if (lineTimer) clearTimeout(lineTimer);
    
    
    container.removeEventListener("mousedown", startDrawing);
    container.removeEventListener("mousemove", drawing);
    container.removeEventListener("mouseup", stopDrawing);
    container.removeEventListener("mouseleave", stopDrawing);

    gameActive = true;
    score = 10;
    scoreElement.textContent = score;
    currentLine = [];
    allLines = [];
    computerLine = null;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    if (gameInterval) clearInterval(gameInterval);
    if (lineTimer) clearTimeout(lineTimer);
    
    gameInterval = setInterval(showComputerLine, 2000);
    
    container.addEventListener("mousedown", startDrawing);
    container.addEventListener("mousemove", drawing);
    container.addEventListener("mouseup", stopDrawing);
    container.addEventListener("mouseleave", stopDrawing);
    container.addEventListener("contextmenu", (e) => e.preventDefault());
}

function showComputerLine() {
    if (!gameActive) return;
    
    if (lineTimer) clearTimeout(lineTimer);
    
    
    if (computerLine) {
        score--;
        scoreElement.textContent = score;
        if (score <= 0) {
            endGame();
            return;
        }
    }
    
    
    computerLine = null;
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    currentLine = [];
    allLines = [];
    
    let x1 = Math.random() * 800 + 50;
    let y1 = Math.random() * 400 + 50;
    let x2 = Math.random() * 800 + 50;
    let y2 = Math.random() * 400 + 50;
    
    computerLine = { x1, y1, x2, y2 };
    
    // Рисуем красную линию
    ctx.beginPath();
    ctx.moveTo(x1, y1);
    ctx.lineTo(x2, y2);
    ctx.strokeStyle = "red";
    ctx.lineWidth = 3;
    ctx.stroke();
    
    // Таймер на исчезновение линии
    lineTimer = setTimeout(() => {
        if (!gameActive) return;
        
        if (computerLine) {
            score--;
            scoreElement.textContent = score;
            if (score <= 0) {
                endGame();
                return;
            }
        }
        
        computerLine = null;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        currentLine = [];
        allLines = [];
        lineTimer = null;
    }, 2000);
}

function linesIntersect(x1, y1, x2, y2, x3, y3, x4, y4) {
    function cross(ax, ay, bx, by) {
        return ax * by - ay * bx;
    }
    
    let v1x = x2 - x1;
    let v1y = y2 - y1;
    let v2x = x4 - x3;
    let v2y = y4 - y3;
    
    let v3x = x3 - x1;
    let v3y = y3 - y1;
    let v4x = x4 - x1;
    let v4y = y4 - y1;
    
    let v5x = x1 - x3;
    let v5y = y1 - y3;
    let v6x = x2 - x3;
    let v6y = y2 - y3;
    
    let c1 = cross(v1x, v1y, v3x, v3y);
    let c2 = cross(v1x, v1y, v4x, v4y);
    let c3 = cross(v2x, v2y, v5x, v5y);
    let c4 = cross(v2x, v2y, v6x, v6y);
    
    return (c1 * c2 < 0) && (c3 * c4 < 0);
}

function checkLineIntersection() {
    if (!computerLine || !gameActive) return false;
    
    
    for (let i = 0; i < allLines.length; i++) {
        let line = allLines[i];
        for (let j = 0; j < line.length - 1; j++) {
            let a = line[j];
            let b = line[j + 1];
            
            if (linesIntersect(
                a.x, a.y, b.x, b.y,
                computerLine.x1, computerLine.y1, computerLine.x2, computerLine.y2
            )) {
                return true;
            }
        }
    }
    return false;
}

function startDrawing(e) {
    if (!gameActive || !computerLine) return;
    e.preventDefault();
    
    isDrawing = true;
    currentLine = [];
    let rect = container.getBoundingClientRect();
    let x = e.clientX - rect.left;
    let y = e.clientY - rect.top;
    
    currentLine.push({ x, y });
}

function drawing(e) {
    if (!isDrawing || !gameActive || !computerLine) return;
    e.preventDefault();
    
    let rect = container.getBoundingClientRect();
    let x = e.clientX - rect.left;
    let y = e.clientY - rect.top;
    
    let lastPoint = currentLine[currentLine.length - 1];
    
    // Рисуем линию
    ctx.beginPath();
    ctx.moveTo(lastPoint.x, lastPoint.y);
    ctx.lineTo(x, y);
    ctx.strokeStyle = "blue";
    ctx.lineWidth = 3;
    ctx.stroke();
    
    currentLine.push({ x, y });
}

function stopDrawing(e) {
    if (!isDrawing || !gameActive) return;
    e.preventDefault();
    isDrawing = false;
    
    if (currentLine.length > 1) {
        allLines.push(currentLine);
        
        
        if (computerLine && checkLineIntersection()) {
            score++;
            scoreElement.textContent = score;
            
            
            if (lineTimer) {
                clearTimeout(lineTimer);
                lineTimer = null;
            }
            
            computerLine = null;
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            currentLine = [];
            allLines = [];
        }
    }
}
function restartGame() {
    startBtn.textContent = "Restart";
    
    if (startBtn) {
        startBtn.addEventListener("click", startGame);
    }
}

function endGame() {
    gameActive = false;
    clearInterval(gameInterval);
    if (lineTimer) clearTimeout(lineTimer);
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    alert("Вы проиграли! Нажмите кнопку Restart, чтобы начать сначала");
    restartGame();
    
    container.removeEventListener("mousedown", startDrawing);
    container.removeEventListener("mousemove", drawing);
    container.removeEventListener("mouseup", stopDrawing);
    container.removeEventListener("mouseleave", stopDrawing);
}