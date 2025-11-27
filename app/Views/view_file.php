<?php
// Header content type 
header('Content-type: ' . mime_content_type($folder . DIRECTORY_SEPARATOR . $nama_file));

header('Content-Disposition: inline; filename="' . $nama_file . '"');

header('Content-Transfer-Encoding: binary');

header('Accept-Ranges: bytes');

// Read the file 
if (is_file($folder . DIRECTORY_SEPARATOR . $nama_file)) {
    @readfile($folder . DIRECTORY_SEPARATOR . $nama_file);
} else {
    // throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    echo "File tidak ditemukan";
}

exit;
