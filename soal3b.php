<?php
// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "testdb");

// Cek koneksi
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Pagination setup
$limit = 12; // jumlah data per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Ambil keyword search (jika ada)
$keyword = isset($_GET['keyword']) ? $mysqli->real_escape_string($_GET['keyword']) : "";

// Query count total data (pakai DISTINCT supaya tidak double karena join)
$count_sql = "SELECT COUNT(DISTINCT p.id) AS total 
              FROM person p 
              LEFT JOIN hobi h ON p.id = h.person_id";

if (!empty($keyword)) {
    $count_sql .= " WHERE p.nama LIKE '%$keyword%'
                    OR p.alamat LIKE '%$keyword%'
                    OR h.hobi LIKE '%$keyword%'";
}

$count_result = $mysqli->query($count_sql);
$total_data = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_data / $limit);

// Query data utama
$sql = "SELECT p.id, p.nama, p.alamat, 
               COALESCE(GROUP_CONCAT(h.hobi SEPARATOR ', '), '-') AS hobi 
        FROM person p 
        LEFT JOIN hobi h ON p.id = h.person_id";

if (!empty($keyword)) {
    $sql .= " WHERE p.nama LIKE '%$keyword%'
              OR p.alamat LIKE '%$keyword%'
              OR h.hobi LIKE '%$keyword%'";
}

$sql .= " GROUP BY p.id 
          LIMIT $limit OFFSET $offset";

$result = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Person dan Hobi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding-bottom: 40px;
        }
        .search-form {
            text-align: center;
            margin: 20px;
        }
        table {
            width: 60%;
            border-collapse: collapse;
            margin: 0 auto;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background: #f2f2f2;
            text-align: center;
        }
        td {
            text-align: left;
        }
        .pagination {
            text-align: center;
            margin-top: 20px;
        }
        .pagination a {
            margin: 0 5px;
            padding: 8px 14px;
            text-decoration: none;
            border: 1px solid black;
            color: black;
        }
        .pagination a.active {
            background-color: black;
            color: white;
        }
    </style>
</head>
<body>

    <h2 style="text-align:center;">Daftar Person dan Hobi</h2>

    <!-- Form Search -->
    <div class="search-form">
        <form method="get">
            <input type="text" name="keyword" placeholder="Cari nama / alamat / hobi" 
                   value="<?php echo htmlspecialchars($keyword); ?>">
            <button type="submit">SEARCH</button>
        </form>
    </div>

    <!-- Table -->
    <table>
        <tr>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Hobi</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['alamat']; ?></td>
                    <td><?php echo $row['hobi']; ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" style="text-align:center;">Tidak ada data</td>
            </tr>
        <?php endif; ?>
    </table>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?php echo $i; ?>&keyword=<?php echo urlencode($keyword); ?>" 
                   class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                   <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        <?php endif; ?>
    </div>

</body>
</html>
