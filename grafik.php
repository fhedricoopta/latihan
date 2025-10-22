<?php
require_once 'config.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'distribution' => [
        'labels' => [],
        'data' => [],
        'colors' => ['#FFC107', '#17a2b8', '#28a745', '#dc3545', '#6f42c1']
    ],
    'growth' => [
        'labels' => [],
        'data' => []
    ],
    'total_pelanggan' => 0,
    'stats' => [
        'kost' => 0,
        'elektronik' => 0,
        'manufaktur' => 0,
        'cctv' => 0
    ]
];

try {
    // Data distribusi jenis layanan
    $sql_distribution = "SELECT 
        jenis_layanan,
        COUNT(*) as jumlah_pelanggan
    FROM kontak 
    WHERE jenis_layanan IS NOT NULL AND jenis_layanan != ''
    GROUP BY jenis_layanan
    ORDER BY jumlah_pelanggan DESC";

    $result_distribution = $conn->query($sql_distribution);
    
    if ($result_distribution && $result_distribution->num_rows > 0) {
        while($row = $result_distribution->fetch_assoc()) {
            $response['distribution']['labels'][] = ucfirst($row['jenis_layanan']);
            $response['distribution']['data'][] = (int)$row['jumlah_pelanggan'];
            
            // Update individual stats
            $service_type = strtolower($row['jenis_layanan']);
            if (isset($response['stats'][$service_type])) {
                $response['stats'][$service_type] = (int)$row['jumlah_pelanggan'];
            }
        }
    } else {
        // Fallback data jika tidak ada data di database
        $response['distribution']['labels'] = ['Kost', 'Elektronik', 'Manufaktur', 'CCTV'];
        $response['distribution']['data'] = [5, 4, 3, 3];
        $response['stats']['kost'] = 5;
        $response['stats']['elektronik'] = 4;
        $response['stats']['manufaktur'] = 3;
        $response['stats']['cctv'] = 3;
    }

    // DATA PERTUMBUHAN BERDASARKAN TAHUN
    $sql_growth = "SELECT 
        YEAR(tanggal_kirim) as tahun,
        COUNT(*) as jumlah_pelanggan
    FROM kontak 
    WHERE tanggal_kirim IS NOT NULL
    GROUP BY YEAR(tanggal_kirim)
    ORDER BY tahun";

    $result_growth = $conn->query($sql_growth);
    
    if ($result_growth && $result_growth->num_rows > 0) {
        while($row = $result_growth->fetch_assoc()) {
            $response['growth']['labels'][] = $row['tahun'];
            $response['growth']['data'][] = (int)$row['jumlah_pelanggan'];
        }
    } else {
        // Fallback data berdasarkan tahun
        $current_year = date('Y');
        for ($year = $current_year - 2; $year <= $current_year; $year++) {
            $response['growth']['labels'][] = $year;
            $response['growth']['data'][] = rand(8, 15);
        }
    }

    // Total kontak/pelanggan
    $sql_total = "SELECT COUNT(*) as total FROM kontak";
    $result_total = $conn->query($sql_total);
    
    if ($result_total) {
        $row = $result_total->fetch_assoc();
        $response['total_pelanggan'] = (int)$row['total'];
    } else {
        $response['total_pelanggan'] = array_sum($response['distribution']['data']);
    }

    $response['success'] = true;

} catch (Exception $e) {
    $response['error'] = $e->getMessage();
    $response['success'] = false;
}

echo json_encode($response);

if ($conn) {
    $conn->close();
}
?>