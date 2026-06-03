
<?php
require_once '../listcard/config.php';
// PERBAIKAN 1: Menambahkan titik koma (;) yang hilang
include 'koneksiKA.php'; 

// grafik kunjungan
$queryGrafik7Hari = "SELECT DATE(waktu_kunjung) as tanggal, COUNT(*) as jumlah 
                     FROM kunjungan 
                     WHERE waktu_kunjung >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                     GROUP BY DATE(waktu_kunjung)
                     ORDER BY tanggal ASC";
$resultGrafik7 = mysqli_query($koneksi, $queryGrafik7Hari);

$labelHari = [];
$dataHari  = [];
while ($row = mysqli_fetch_assoc($resultGrafik7)) {
    $labelHari[] = date('d M', strtotime($row['tanggal']));
    $dataHari[]  = $row['jumlah'];
}

// 1. Total Pengguna
$queryUser = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users");
$dataUser = mysqli_fetch_assoc($queryUser);
$totalUser = $dataUser['total']; 

// 2. Total Konten
$queryKonten = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM konten_budaya");
$dataKonten = mysqli_fetch_assoc($queryKonten);
$totalKonten = $dataKonten['total'];

// 3. Ulasan Baru
$bulanIni = date('m');
$tahunIni = date('Y');
$queryUlasan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM reviews WHERE MONTH(created_at) = '$bulanIni' AND YEAR(created_at) = '$tahunIni'");
$dataUlasan = mysqli_fetch_assoc($queryUlasan);
$totalUlasanBaru = $dataUlasan['total'];

// 4. Kunjungan Hari Ini
$hariIni = date('Y-m-d');
$queryKunjungan = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kunjungan WHERE DATE(waktu_kunjung) = '$hariIni'");
$dataKunjungan = mysqli_fetch_assoc($queryKunjungan);
$kunjunganHariIni = $dataKunjungan['total'];

// Grafik Kunjungan
$queryGrafik = "SELECT MONTH(waktu_kunjung) as bulan, COUNT(*) as jumlah 
                FROM kunjungan 
                WHERE YEAR(waktu_kunjung) = YEAR(CURDATE()) 
                GROUP BY MONTH(waktu_kunjung)";
$resultGrafik = mysqli_query($koneksi, $queryGrafik);

$dataBulan = [];
$dataJumlah = [];
while($row = mysqli_fetch_assoc($resultGrafik)) {
    $dataBulan[] = $row['bulan']; 
    $dataJumlah[] = $row['jumlah'];
}

// Pie Chart
$queryPie = "SELECT k.nama_kategori AS kategori, COUNT(*) as total 
             FROM konten_budaya kb
             JOIN kategori k ON kb.id_kategori = k.id_kategori
             GROUP BY k.nama_kategori";
$resultPie = mysqli_query($koneksi, $queryPie);

$labelKategori = [];
$jumlahKonten = [];
while($row = mysqli_fetch_assoc($resultPie)) {
    $labelKategori[] = $row['kategori'];  
    $jumlahKonten[] = $row['total'];     
}

// Log Aktivitas Terbaru (Proses query dipindahkan ke sini, looping di dalam HTML)
$queryLog = "SELECT waktu, pengguna, aktivitas, status 
             FROM log_aktivitas 
             ORDER BY waktu DESC 
             LIMIT 5";
$resultLog = mysqli_query($koneksi, $queryLog);
?>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <link rel="stylesheet" href="styleDC.css">


    

    

        <h1 class="page-title">Dashboard</h1>

        <div class="rangkum_data">
            <div class="isi_rangkum">
                <h4>Total Pengguna</h4>
                <h5><?= number_format($totalUser, 0, ',', '.'); ?></h5>
                <p><span class="green">↑ 12% dari bulan lalu</span></p>
            </div>

            <div class="isi_rangkum">
                <h4>Total Konten</h4>
                <h5><?= number_format($totalKonten, 0, ',', '.'); ?></h5>
                <p><span class="green">↑ 8% dari bulan lalu</span></p>
            </div>

            <div class="isi_rangkum">
                <h4>Ulasan Baru</h4>
                <h5><?= number_format($totalUlasanBaru, 0, ',', '.'); ?></h5>
                <p><span class="red">↓ 2% dari bulan lalu</span></p>
            </div>

            <div class="isi_rangkum">
                <h4>Kunjungan Hari Ini</h4>
                <h5><?= number_format($kunjunganHariIni, 0, ',', '.'); ?></h5>
                <p><span class="red">↓ 10% dari kemarin</span></p>
            </div>
        </div>

        <div class="charts-row">
            <div class="chart-container">
                <h2>Kunjungan 7 Hari Terakhir</h2>
                <canvas id="grafikKunjungan"></canvas>
            </div>

            <div class="chart-container">
                <h2>Distribusi Konten</h2>
                <canvas id="grafikDistribusi"></canvas>
            </div>
        </div>

        <div class="table-container">
            <h2>Aktivitas Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // PERBAIKAN 2: Looping tabel ditaruh di dalam struktur <tbody> HTML
                    if(mysqli_num_rows($resultLog) > 0) {
                        while($row = mysqli_fetch_assoc($resultLog)) {
                            // Memberikan class CSS dinamis bawaan kode Anda
                            $status_class = ($row['status'] == 'Sukses') ? 'status-sukses' : 'status-aktif';
                            if ($row['status'] == 'Ditolak') $status_class = 'status-ditolak';

                            echo "<tr>";
                            echo "<td>".date('H:i', strtotime($row['waktu']))."</td>";
                            echo "<td>".htmlspecialchars($row['pengguna'])."</td>";
                            echo "<td>".htmlspecialchars($row['aktivitas'])."</td>";
                            echo "<td class='$status_class'>".htmlspecialchars($row['status'])."</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align:center;'>Tidak ada aktivitas terbaru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Notification bell
    document.getElementById('notification-bell').addEventListener('click', function (e) {
        e.preventDefault();
        const dropdown = document.getElementById('notification-dropdown');
        if (dropdown) {
            dropdown.classList.toggle('hidden');
        }
    });

    // DIAGRAM 1: GRAFIK GARIS (Kunjungan)
    const ctxKunjungan = document.getElementById('grafikKunjungan');
    if (ctxKunjungan) {
        new Chart(ctxKunjungan.getContext('2d'), {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labelHari); ?>,
                datasets: [{
                    label: 'Jumlah Kunjungan',
                    data: <?php echo json_encode($dataHari); ?>,
                    borderColor: '#6D2323',
                    backgroundColor: 'rgba(109, 35, 35, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 5,
                    pointBackgroundColor: '#6D2323',
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: false, grid: { display: true } },
                    x: { grid: { display: false } }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                }
            }
        });
        ctxKunjungan.parentElement.style.height = '300px';
    }

    // DIAGRAM 2: DONUT CHART (Distribusi Konten)
    const ctxDistribusi = document.getElementById('grafikDistribusi');
    if (ctxDistribusi) {
        const dataKategori = <?php echo json_encode($labelKategori); ?>;
        const dataJumlah   = <?php echo json_encode($jumlahKonten); ?>;

        const finalLabels = dataKategori.length > 0 ? dataKategori : ['Belum Ada Data'];
        const finalData   = dataJumlah.length > 0   ? dataJumlah   : [1];
        const finalColors = dataKategori.length > 0
            ? ['#6D2323', '#903030', '#A84848', '#C06060', '#D87878']
            : ['#e0e0e0'];

        new Chart(ctxDistribusi.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: finalLabels,
                datasets: [{
                    label: 'Jumlah Konten',
                    data: finalData,
                    backgroundColor: finalColors,
                    hoverOffset: 4,
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { boxWidth: 10, padding: 15 }
                    },
                    tooltip: { enabled: dataKategori.length > 0 }
                }
            }
        });
        ctxDistribusi.parentElement.style.height = '300px';
    }
</script>