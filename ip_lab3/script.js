const imagePaths = [
    'images/window1.jpg',
    'images/window2.jpg',
    'images/window3.jpg',
    'images/window4.jpg',
    'images/window5.jpg',
    'images/window6.jpg',
    'images/window7.jpg',
    'images/window8.jpg',
    'images/window9.jpg',
    'images/window10.jpg'
];


let windows = [];
const isFixed = [false, false, false, false, false, false, false, false, false, false];
let currentVisibleIndex = -1;

const bigImage = document.getElementById('big-image');


function createGallery() {
    const columnsContainer = document.getElementById('gallery-columns');
    
    for (let i = 0; i < 3; i++) {
        const windowsDiv = document.createElement('div');
        windowsDiv.className = 'windows';
        
        
        let windowsInColumn = 3;
        if (i === 2) {
            windowsInColumn = 4; 
        }
        
        
        for (let j = 0; j < windowsInColumn; j++) {
            const windowDiv = document.createElement('div');
            windowDiv.className = 'window';
            
            const img = document.createElement('img');
            let actualIndex;
            if (i === 0) actualIndex = j;
            else if (i === 1) actualIndex = 3 + j;
            else actualIndex = 6 + j;
            
            img.src = imagePaths[actualIndex];
            img.alt = `window${actualIndex + 1}`;
            img.id = `window-${actualIndex + 1}`;
            
            
            img.style.visibility = 'hidden';
            
            windowDiv.appendChild(img);
            windowsDiv.appendChild(windowDiv);
            
            
            windows[actualIndex] = img;
        }
        
        columnsContainer.appendChild(windowsDiv);
    }
}


function showBigImage(index) {
    const imageSrc = windows[index].src;
    bigImage.src = imageSrc;
    bigImage.style.display = 'block';
}


function showRandomWindow() {
    // Создаём массив индексов незафиксированных окон
    const availableIndices = [];
    for (let i = 0; i < windows.length; i++) {
        if (!isFixed[i]) {
            availableIndices.push(i);
        }
    }
    
    if (availableIndices.length === 0) {
        clearInterval(intervalId); // Останавливаем интервал
        return;
    }
    
    if (currentVisibleIndex !== -1 && !isFixed[currentVisibleIndex]) {
        windows[currentVisibleIndex].style.visibility = 'hidden';
    }
    
    
    let randomAvailableIndex;
    if (availableIndices.length === 1 && availableIndices[0] === currentVisibleIndex) {
        
        randomAvailableIndex = currentVisibleIndex;
    } else {
        do {
            randomAvailableIndex = availableIndices[Math.floor(Math.random() * availableIndices.length)];
        } while (randomAvailableIndex === currentVisibleIndex && availableIndices.length > 1);
    }
    
    
    windows[randomAvailableIndex].style.visibility = 'visible';
    currentVisibleIndex = randomAvailableIndex;
}

function showFirstRandomWindow() {
    const availableIndices = [];
    for (let i = 0; i < windows.length; i++) {
        if (!isFixed[i]) {
            availableIndices.push(i);
        }
    }
    
    if (availableIndices.length > 0) {
        const randomIndex = availableIndices[Math.floor(Math.random() * availableIndices.length)];
        windows[randomIndex].style.visibility = 'visible';
        currentVisibleIndex = randomIndex;
    }
}

createGallery();

for (let i = 0; i < windows.length; i++) {
    windows[i].addEventListener('click', function() {
        if (!isFixed[i]) {
            isFixed[i] = true;
            showBigImage(i);
            
        
        } else {
            showBigImage(i);
        }
    });
}

// Показываем первое случайное окно
showFirstRandomWindow();

// Запускаем интервал для показа случайных окон (каждые 2 секунды)
const intervalId = setInterval(showRandomWindow, 2000);