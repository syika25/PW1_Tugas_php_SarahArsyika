<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas PHP</title>
    <style>
        th, td{
            border: 1px solid black;
        }
        th{
            background: orange;
        }
        .hijau{
            background: lightgreen;
        }
        .biru{
            background: cyan;
        }
        .kuning{
            background: yellow;
        }
    </style>
</head>
<body>
    
    <h2>Tugas 1 : Pengulangan 1-10</h2>
    <p>Tampilan data yang hanya bernilai genap :</p>

    <?php
        for($i = 1; $i <= 10; $i++){
            if($i % 2 == 0){
                echo $i . " ";
            }
        }
    ?>

    <h2>Tugas 2 : Tabel Perkalian 1-10</h2>

    <table>
        <tr>
            <th>Bilangan</th>

            <?php
                for($i = 1; $i <= 10; $i++){
                    echo "<th>$i</th>";
                }
            ?>

            <?php
                for($i = 1; $i <= 10; $i++){
                    echo "<tr>";

                    echo "<td class='hijau'>$i</td>";

                    for($j = 1; $j <= 10; $j++){
                        $hasil = $i * $j;
                        
                        if($hasil % 2 == 0){
                            echo "<td class='biru'>$hasil</td>";
                        }else{
                            echo "<td class='kuning'>$hasil</td>";
                        }    
                    }
                    echo "</tr>";
                }
            ?>
        </tr>
    </table>

</body>
</html>