<?php

function wilayah_fetch($url) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 30,
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    return $err ? false : $response;
}

function get_province() {
    return wilayah_fetch('https://wilayah.id/api/provinces.json');
}

function get_regencies($province_id) {
    if (empty($province_id)) {
        return false;
    }

    return wilayah_fetch('https://wilayah.id/api/regencies/' . urlencode($province_id) . '.json');
}

