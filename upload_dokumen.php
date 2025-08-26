<?php

if (isset($_FILES["document"]) && $_FILES["document"]["error"] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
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

		<style>
	.button {
  display: inline-block;
  border-radius: 4px;
  background-color: #1e00ffff;
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 30px;
  padding: 20px;
  width: 300px;
  transition: all 0.5s;
  cursor: pointer;
  margin: 5px;
}

.button span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}

.button span:after {
  content: '\00bb';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}

.button:hover span {
  padding-right: 25px;
}

.button:hover span:after {
  opacity: 1;
  right: 0;
}

		.button:hover {
  box-shadow: 0 20px 16px 0 rgba(0,0,0,0.24),
  0 17px 50px 0 rgba(0,0,0,0.19);
  border-radius: 18px;
}


</style>

<br>
<button class="button" onclick="window.location.href='upload_dokumen_eKertas_Kerja.html'">
    <span>Kembali</span>
</button>