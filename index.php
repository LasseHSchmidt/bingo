<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bingo - Lokal Lyd</title>
    <style>
        :root {
            --primary-color: #2c3e50;
            --bg-color: #f4f7f6;
            --cell-bg: #ffffff;
            --called-bg: #27ae60;
            --text-color: #333;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            margin: 0;
            user-select: none;
        }

        .bingo-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 95%;
        }

        table.bingo {
            border-collapse: separate;
            border-spacing: 8px;
        }

        table.bingo td {
            padding: 0;
            width: 55px;
            height: 55px;
            border-radius: 10px;
        }

        table.bingo a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            text-decoration: none;
            font-size: 22px;
            font-weight: bold;
            color: #ccc;
            background-color: var(--cell-bg);
            border: 2px solid #ddd;
            border-radius: 10px;
            transition: all 0.1s ease;
        }

        table.bingo td.active a {
            background-color: var(--called-bg);
            border-color: #219150;
            color: white;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.2);
        }

        table.bingo a:active {
            transform: scale(0.92);
        }

        .controls { margin-top: 30px; }

        .reset-btn {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 0.85em;
            opacity: 0.7;
            transition: opacity 0.3s;
        }

        .reset-btn:hover { opacity: 1; }

        @keyframes highlight {
            0% { transform: scale(1); filter: brightness(1.5); }
            100% { transform: scale(1); filter: brightness(1); }
        }

        .last-added a {
            animation: highlight 0.4s ease-out;
            border-color: #f39c12 !important;
            border-width: 3px;
        }
    </style>
</head>
<body onload="checkSound();">

    <audio id="clickSound" src="click.mp3" preload="auto"></audio>

    <h1>Bingo Board</h1>

    <?php
    $bingofile = "bingo.txt";
    $bingotal = array_fill(1, 90, "");
    $lastAction = isset($_GET["action"]) ? $_GET["action"] : "";

    if (file_exists($bingofile)) {
        $data = file_get_contents($bingofile);
        if (!empty($data)) {
            $tempArray = explode("-", $data);
            foreach($tempArray as $val) {
                if ($val >= 1 && $val <= 90) $bingotal[$val] = $val;
            }
        }
    }

    if ($lastAction != "") {
        if ($lastAction == "reset") {
            $bingotal = array_fill(1, 90, "");
        } else if (is_numeric($lastAction)) {
            $num = (int)$lastAction;
            if ($num >= 1 && $num <= 90) {
                if ($bingotal[$num] != "") {
                    $bingotal[$num] = "";
                } else {
                    $bingotal[$num] = $num;
                }
            }
        }
        file_put_contents($bingofile, implode("-", array_filter($bingotal)));
    }

    echo "<div class='bingo-container'>";
    echo "<table class='bingo'>";
    for ($row = 0; $row < 9; $row++) {
        echo "<tr>";
        for ($col = 1; $col <= 10; $col++) {
            $current = ($row * 10) + $col;
            $isActive = ($bingotal[$current] != "");
            $cellClass = $isActive ? "active" : "";
            
            if ($lastAction == $current && $isActive) {
                $cellClass .= " last-added";
            }

            echo "<td class='$cellClass'><a href='?action=$current'>$current</a></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    ?>

    <div class="controls">
        <a href="?action=reset" class="reset-btn" onclick="return confirm('Vil du nulstille alle tal?')">Nulstil plade</a>
    </div>

    <script>
        function checkSound() {
            const urlParams = new URLSearchParams(window.location.search);
            const action = urlParams.get('action');
            
            if (action && !isNaN(action)) {
                const audio = document.getElementById('clickSound');
                if (audio) {
                    audio.currentTime = 0;
                    // Vi bruger en lille timeout for at sikre, at browseren er klar efter reload
                    setTimeout(() => {
                        audio.play().catch(e => console.log("Lyd kræver interaktion"));
                    }, 50);
                }
            }
        }
    </script>

</body>
</html>