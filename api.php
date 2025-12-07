<?php
// api.php - Backend untuk EA Smart AI Pro
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$file_status = 'status.json';
$file_command = 'command.txt';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// 1. EA Mengirim Laporan Status (Update)
if ($action == 'update_status') {
    $json = file_get_contents('php://input');
    if ($json) {
        // Tambahkan timestamp server
        $data = json_decode($json, true);
        $data['last_update'] = time();
        file_put_contents($file_status, json_encode($data, JSON_PRETTY_PRINT));
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No data']);
    }
}

// 2. EA Meminta Perintah (Read Command)
else if ($action == 'get_command') {
    if (file_exists($file_command)) {
        echo file_get_contents($file_command);
    } else {
        echo "NONE";
    }
}

// 3. Dashboard Meminta Status (Read Status)
else if ($action == 'get_status') {
    if (file_exists($file_status)) {
        echo file_get_contents($file_status);
    } else {
        echo json_encode(['status' => 'waiting']);
    }
}

// 4. Dashboard Mengirim Perintah (Set Command)
else if ($action == 'set_command') {
    $cmd = isset($_GET['cmd']) ? $_GET['cmd'] : '';
    if ($cmd) {
        file_put_contents($file_command, $cmd);
        echo json_encode(['status' => 'success', 'cmd' => $cmd]);
    }
}

else {
    echo json_encode(['status' => 'ready']);
}
?>
