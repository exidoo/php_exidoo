<?php
// Cek apakah ada step dikirim via POST
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;

// Untuk menampung data input sementara
$data1 = $_POST['data1'] ?? '';
$data2 = $_POST['data2'] ?? '';
$data3 = $_POST['data3'] ?? '';

switch ($step) {
    case 1:
        echo "<h2>Form Biodata</h2>";
        echo "<form method='post'>";
        echo "Masukkan Nama: <input type='text' name='data1' required><br><br>";
        echo "<input type='hidden' name='step' value='2'>";
        echo "<button type='submit'>Submit</button>";
        echo "</form>";
        break;

    case 2:
        echo "<h2>Form Biodata</h2>";
        echo "<form method='post'>";
        echo "Nama : <b>$data1</b><br><br>";
        echo "Masukkan Umur: <input type='number' name='data2' required><br><br>";
        echo "<input type='hidden' name='data1' value='$data1'>";
        echo "<input type='hidden' name='step' value='3'>";
        echo "<button type='submit'>Submit</button>";
        echo "</form>";
        break;

    case 3:
            echo "<h2>Form Biodata</h2>";
        echo "<form method='post'>";
        echo "Nama: <b>$data1</b><br>";
        echo "Umur: <b>$data2</b><br><br>";
        echo "Masukkan Hobi: <input type='text' name='data3' required><br><br>";
        echo "<input type='hidden' name='data1' value='$data1'>";
        echo "<input type='hidden' name='data2' value='$data2'>";
        echo "<input type='hidden' name='step' value='4'>";
        echo "<button type='submit'>Submit</button>";
        echo "</form>";
        break;

    case 4:
            echo "<h2>Form Biodata</h2>";
        echo "<p><b>Ringkasan Biodata:</b></p>";
        echo "Nama: <b>$data1</b><br>";
        echo "Umur: <b>$data2</b><br>";
        echo "Hobi: <b>$data3</b><br>";
        break;

    default:
        echo "<p>Step tidak dikenal!</p>";
        break;
}
?>
