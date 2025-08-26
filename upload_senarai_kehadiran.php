<?php

if (isset($_FILES["document"]) && $_FILES["document"]["error"] === UPLOAD_ERR_OK) {
    $targetDir = "Senarai Kehadiran/";
    $fileName = basename($_FILES["document"]["name"]);
    $targetFile = $targetDir . $fileName;

    $fileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $allowedTypes = ["pdf", "doc", "docx", "jpg", "png"];
	
    // Semak jenis fail
    if (!in_array($fileType, $allowedTypes)) {
        echo "Hanya fail PDF, DOC, dan DOCX dibenarkan.";
        exit;
    }

    // Boleh tambah semakan saiz fail di sini jika perlu

    // Pindahkan fail ke folder
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true); // Cipta folder jika tak wujud
    }

    if (move_uploaded_file($_FILES["document"]["tmp_name"], $targetFile)) {
        echo "Fail berjaya dimuat naik: " . htmlspecialchars($fileName);
    } else {
        echo "Ralat semasa memuat naik fail.";
    }
} else {
    echo "Sila pilih fail untuk dimuat naik.";
}
?>