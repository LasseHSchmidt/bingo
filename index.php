<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01//EN">
<html>
    <head>
        <meta name="generator" content=
              "HTML Tidy for Windows (vers 14 February 2006), see www.w3.org">
        <title></title>
    </head>
    <body onload="document.input.number.focus()">	
    <style type="text/css">
        table.bingo {
            border-width: 1px;
            border-spacing: 2px;
            border-style: outset;
            border-color: blue;
            border-collapse: collapse;
            background-color: white;
        }
        table.bingo th {
            border-width: 1px;
            padding: 2px;
            border-style: outset;
            border-color: blue;
            background-color: #fff5ee;
            border-radius: 6px;
            -moz-border-radius: 6px;
        }
        table.bingo td {
            text-align:center;
            font-family:verdana;
            font-size:40px;
            border-width: 1px;
            padding: 2px;
            border-style: outset;
            border-color: blue;
            background-color: #fff5ee;
            height: 70px;
            width: 70px;
            border-radius: 6px;
            -moz-border-radius: 6px;
        }
    </style>

    <?php
    $bingofile = "bingo.txt";

    $fh = fopen($bingofile, 'r');
    $filesize = filesize($bingofile);
    if ($filesize == 0) {
        $filesize = 1;
    }
    $data = fread($fh, $filesize);
    $bingotal = explode("-", $data);
    fclose($fh);
    $fh = fopen($bingofile, 'w') or die("can't open file");

    if (count($_GET)) {
        $number = $_GET["number"];
        if ($number == "dall") {
            for ($i = 1; $i <= 90; $i++) {
                $bingotal[$i] = "";
            }
        } else if ($number >= 1 && $number <= 90) {
            $bingotal[$number] = $number;
        } else if (substr($number, 0, 1) == "d") {
            $number = substr($number, 1, 2);
            if ($number >= 1 && $number <= 90) {
                $bingotal[$number] = "";
            }
        }
    }
    $data = implode("-", $bingotal);
    fwrite($fh, $data);
    fclose($fh);

    print "<table class='bingo'>";
    print "<tr>";
    for ($i = 1; $i <= 10; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 11; $i <= 20; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 21; $i <= 30; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 31; $i <= 40; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 41; $i <= 50; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 51; $i <= 60; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 61; $i <= 70; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 71; $i <= 80; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";
    print "<tr>";
    for ($i = 81; $i <= 90; $i++) {
        print "<td>$bingotal[$i]</td>";
    }
    print "</tr>";

    print "</table>";
    ?>

    <form name="input" action="index.php" method="get">
        <input type="text" name="number" autocomplete="off"/>
        &nbsp;&nbsp;Tal mellem 1 og 90 - "d23" sletter nr 23 - "dall" sletter alle tal
        <input type="hidden" value="Submit" />
    </form> 
</body>
</html>
