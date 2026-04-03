<?php
include 'rajaongkir.php';

$prov_id = isset($_POST['prov_id']) ? trim($_POST['prov_id']) : '';
$response = get_regencies($prov_id);

echo "<option value=''>Pilih Kota</option>";

if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['data']) && is_array($data['data'])) {
        foreach ($data['data'] as $item) {
            $id = isset($item['code']) ? $item['code'] : '';
            $name = isset($item['name']) ? $item['name'] : '';
            if ($id !== '' && $name !== '') {
                echo "<option value='" . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</option>";
            }
        }
    }
}
