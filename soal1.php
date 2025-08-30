<?php

$jml = $_GET['jml'];
echo "<table border='1' cellspacing='0' cellpadding='5' style='border-collapse:collapse;'>\n";

for ($a = $jml; $a > 0; $a--) {
  $total = 0;
  for ($b = $a; $b > 0; $b--) {
    $total += $b;
  }

  // Baris total
  echo "<tr><td colspan=\"$a\" style='text-align:center; width:50x;'>TOTAL: $total</td></tr>\n";

  // Baris angka
  echo "<tr>\n";
  for ($b = $a; $b > 0; $b--) {
    echo "<td style='width:50px; text-align:center;'>$b</td>";
  }
  echo "</tr>\n";
}

echo "</table>";
?>
