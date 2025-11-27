<?php
function date_indo($var)
{
    date_default_timezone_set('Asia/Jakarta');
    $date = strftime('%d-%m-%Y', strtotime($var));
    $orderdate = explode('-', $date);
    $day = $orderdate[0];
    if (empty($orderdate[1])) {
        return '';
    }
    $month = $orderdate[1];
    $year = $orderdate[2];
    switch ($month) {
        case "1":
            $nm = "Januari";
            break;
        case "2":
            $nm = "Februari";
            break;
        case "3":
            $nm = "Maret";
            break;
        case "4":
            $nm = "April";
            break;
        case "5":
            $nm = "Mei";
            break;
        case "6":
            $nm = "Juni";
            break;
        case "7":
            $nm = "Juli";
            break;
        case "8":
            $nm = "Agustus";
            break;
        case "9":
            $nm = "September";
            break;
        case "10":
            $nm = "Oktober";
            break;
        case "11":
            $nm = "November";
            break;
        case "12":
            $nm = "Desember";
            break;
    }
    $daten = $day . ' ' . $nm . ' ' . $year;
    return $daten;
}

function date_indo_2($var)
{
    date_default_timezone_set('Asia/Jakarta');
    $date = strftime('%d-%m-%Y-%H-%M', strtotime($var));
    $orderdate = explode('-', $date);
    $day = $orderdate[0];
    $month = $orderdate[1];
    $year = $orderdate[2];
    $hour = $orderdate[3];
    $minute = $orderdate[4];
    switch ($month) {
        case "1":
            $nm = "Januari";
            break;
        case "2":
            $nm = "Februari";
            break;
        case "3":
            $nm = "Maret";
            break;
        case "4":
            $nm = "April";
            break;
        case "5":
            $nm = "Mei";
            break;
        case "6":
            $nm = "Juni";
            break;
        case "7":
            $nm = "Juli";
            break;
        case "8":
            $nm = "Agustus";
            break;
        case "9":
            $nm = "September";
            break;
        case "10":
            $nm = "Oktober";
            break;
        case "11":
            $nm = "November";
            break;
        case "12":
            $nm = "Desember";
            break;
    }
    $daten = $day . ' ' . $nm . ' ' . $year . ' ' . $hour . ':' . $minute;
    return $daten;
}

function mySandi($string, $action = 'd')
{
    // you may change these values to your own
    $secret_key = 'BPJAMSOSTEKpng.key';
    $secret_iv = 'bpjamsostekiv.,';

    $output = false;
    $encrypt_method = "AES-256-CBC";
    $key = hash('sha256', $secret_key);
    $iv = substr(hash('sha256', $secret_iv), 0, 16);

    if ($action == 'e') {
        $output = base64_encode(openssl_encrypt($string, $encrypt_method, $key, 0, $iv));
    } else if ($action == 'd') {
        $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    }

    return $output;
}

function random_str($length = 5)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}
function format_ribuan($angka)
{
    $final = number_format($angka, 0, ',', '.');
    return $final;
}

function limit_text($text, $limit)
{
    if (str_word_count($text, 0) > $limit) {
        $words = str_word_count($text, 2);
        $pos   = array_keys($words);
        $text  = substr($text, 0, $pos[$limit]) . '...';
    }
    return $text;
}



function nilai_huruf($nilai)
{
    // $ci = &get_instance();
    // $ci->load->database();
    $db = db_connect();

    //	$nl = floor($nilai*4)/4; 
    $nl = number_format(round($nilai, 2), 2);
    $q = $db->query("SELECT * FROM skala_nilai ")->getResult();
    foreach ($q as $dt) {
        if ($nl >= $dt->bobot_nilai_min && $nl <= $dt->bobot_nilai_max) {;
            $res = $dt->nilai_huruf;
        }
    }
    return $res;
}

function nilai_indeks($nilai)
{
    $db = db_connect();

    //	$nl = floor($nilai*4)/4; 
    $nl = number_format(round($nilai, 2), 2);
    $q = $db->query("SELECT * FROM skala_nilai ")->getResult();
    foreach ($q as $dt) {
        if ($nl >= $dt->bobot_nilai_min && $nl <= $dt->bobot_nilai_max) {;
            $res = $dt->nilai_indeks;
        }
    }
    return $res;
}

function predikat_lulus($nilai)
{
    $db = db_connect();

    $q = $db->query("SELECT * FROM predikat_lulus ORDER BY ipk_max DESC")->getResult();
    $predikat = '';
    foreach ($q as $dt) {
        if ($nilai <= $dt->ipk_max && $nilai >= $dt->ipk_min) {
            $predikat = $dt->nama;
        }
    }
    return $predikat;
}

function validateDate($date, $format = 'Y-m-d')
{
    $d = DateTime::createFromFormat($format, $date);
    // The Y ( 4 digits year ) returns TRUE for any integer with any number of digits so changing the comparison from == to === fixes the issue.
    return $d && $d->format($format) === $date;
}
