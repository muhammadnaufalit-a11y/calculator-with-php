<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nit Kalkulator</title>

   <!-- style css -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom, #227aff, #6730e6);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 20px 25px;
            border-radius: 10px;
            width: 280px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        input, select, button {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 12px;
        }

        button:hover {
            background-color: #43a047;
        }

        .hasil {
            margin-top: 12px;
            font-weight: bold;
            text-align: center;
        }

        .judul {
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <div class="box">
        <h2 class="judul">Kalkulator Punya Nit Sigma</h2><br>
        <form action="" method="post">
            Angka 1:
            <input type="text" name="angka1"><br>

            Angka 2:
            <input type="text" name="angka2"><br>

            Operator
            <select name="operator">
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="x">x</option>
                <option value="/">/</option>
            </select>

            <button type="submit" name="hitung">Hitung</button>
        </form>

        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = $_POST['angka1'];
            $angka2 = $_POST['angka2'];
            $operator = $_POST['operator'];

            //Penjumlahan
            if ($operator == "+") {
                $hasil = $angka1 + $angka2;
            }
            //Pengurangan
            else if ($operator == "-") {
                $hasil = $angka1 - $angka2;
            }
            //Perkalian
            else if ($operator == "x") {
                $hasil = $angka1 * $angka2;
            }
            //Pembagian
            else if ($operator == "/") {
                $hasil = $angka1 / $angka2;
            }

            echo "<div class='hasil'>";
            echo "$angka1 $operator $angka2 <br>";
            echo "= $hasil";
            echo "</div>";
        }
        ?>
    </div>

</body>
</html>
