<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $hp = (int) $_POST['hp'];
            $attacco = (int) $_POST['attacco'];
            $difesa = (int) $_POST['difesa'];
            $att_sp = (int) $_POST['att_sp'];
            $dif_sp = (int) $_POST['dif_sp'];
            $velocita = (int) $_POST['velocita'];
        }



    /*

    devo fare il form con 6 campi

    utilizzo la funzione della similarità per trovare i pokemon simili la prossima volta
    */
    ?>

    <form method="POST">
        <div>
            <label for="hp">HP:</label>
            <input type="number" id="hp" name="hp" min="1" max="255" required>
        </div>

        <div>
            <label for="attacco">Attacco:</label>
            <input type="number" id="attacco" name="attacco" min="1" max="255" required>
        </div>

        <div>
            <label for="difesa">Difesa:</label>
            <input type="number" id="difesa" name="difesa" min="1" max="255" required>
        </div>

        <div>
            <label for="att_sp">Attacco Speciale:</label>
            <input type="number" id="att_sp" name="att_sp" min="1" max="255" required>
        </div>

        <div>
            <label for="dif_sp">Difesa Speciale:</label>
            <input type="number" id="dif_sp" name="dif_sp" min="1" max="255" required>
        </div>

        <div>
            <label for="velocita">Velocità:</label>
            <input type="number" id="velocita" name="velocita" min="1" max="255" required>
        </div>

        <button type="submit">Trova Pokémon simili</button>



    
</body>
</html>