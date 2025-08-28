<?php
// ===== Fungsi =====
function hitungLuasPersegi($sisi) {
    // Variabel $sisi bersifat lokal dalam fungsi
    return $sisi * $sisi;
}

// Variabel global
$namaGlobal = "Latihan PHP";

function tampilkanNamaGlobal() {
    global $namaGlobal; // akses variabel global
    echo "Nama Global: $namaGlobal <br>";
}

?>

    <hr>

    <h2>Form HTML</h2>
    <form method="get">
        Nama: <input type="text" name="nama"><br>
        Umur: <input type="number" name="umur"><br>
        <button type="submit">Kirim</button>
    </form>

    <?php
    if (isset($_GET["nama"]) && isset($_GET["umur"])) {
        echo "<p>Halo, " . $_GET["nama"] . ". Umur kamu " . $_GET["umur"] . " tahun.</p>";
    }
    ?>

    <hr>

    <h2>Form HTML</h2>
    <form method="post">
        Program Studi:
        <select name="prodi">
            <option value="trpl">TRPL</option>
            <option value="trkj">TRKJ</option>
            <option value="trmg">TRMG</option>
        </select><br>
        <button type="submit">Kirim</button>
    </form>

    <?php
    if (isset($_POST["prodi"])) {
        echo "<p>Program studi yang dipilih: " . $_POST["prodi"] . "</p>";
    }
    ?>
</body>
</html>
