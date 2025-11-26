<?php
class TrafficLight {
    public $color;
    
    public function __construct() {
        $this->color = 'красный';
    }
    
    public function work() {
        if ($this->color == 'красный') {
            $this->color = 'зеленый';
        } else if ($this->color == 'зеленый') {
            $this->color = 'желтый';
        } else if ($this->color == 'желтый') {
            $this->color = 'красный';
        }
    }
    
    public function getColor() {
        return "Сейчас горит: " . $this->color;
    }
}

$trafficLight = new TrafficLight();
$log = [];
$log[] = "Начальный цвет: " . $trafficLight->getColor();

for ($i = 0; $i < 5; $i++) {
    $trafficLight->work();
    $log[] = "Сменили цвет... " . $trafficLight->getColor();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Светофор</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-color: #f0f0f0;
        }
        
        .traffic-light {
            width: 120px;
            background-color: #333;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .light {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 10px auto;
            background-color: #666;
            transition: background-color 0.5s;
        }
        
        .red.active {
            background-color: #ff0000;
            box-shadow: 0 0 20px #ff0000;
        }
        
        .yellow.active {
            background-color: #ffff00;
            box-shadow: 0 0 20px #ffff00;
        }
        
        .green.active {
            background-color: #00ff00;
            box-shadow: 0 0 20px #00ff00;
        }
        
        button {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        
        button:hover {
            background-color: #0056b3;
        }
        
        .log {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            max-width: 400px;
            border-left: 4px solid #007bff;
        }
        
        .log p {
            margin: 5px 0;
            padding: 5px;
        }
    </style>
</head>
<body>
    <h1>Интерактивный светофор</h1>
    
    <div class="traffic-light">
        <div class="light red active" id="red"></div>
        <div class="light yellow" id="yellow"></div>
        <div class="light green" id="green"></div>
    </div>
    
    <button onclick="changeLight()">Сменить цвет</button>
    
    <div class="log">
        <h3>Лог изменений:</h3>
        <?php foreach ($log as $entry): ?>
            <p><?php echo $entry; ?></p>
        <?php endforeach; ?>
    </div>

    <script>
        let currentColor = 'red';
        const lights = {
            'red': document.getElementById('red'),
            'yellow': document.getElementById('yellow'),
            'green': document.getElementById('green')
        };
        
        function changeLight() {
            lights[currentColor].classList.remove('active');
            
            if (currentColor === 'red') {
                currentColor = 'green';
            } else if (currentColor === 'green') {
                currentColor = 'yellow';
            } else {
                currentColor = 'red';
            }
            
            lights[currentColor].classList.add('active');
            
            const logDiv = document.querySelector('.log');
            const newEntry = document.createElement('p');
            newEntry.textContent = "Сменили цвет... Сейчас горит: " + getRussianColor(currentColor);
            logDiv.appendChild(newEntry);
        }
        
        function getRussianColor(color) {
            const colors = {
                'red': 'красный',
                'yellow': 'желтый',
                'green': 'зеленый'
            };
            return colors[color];
        }
    </script>
</body>
</html>