<?php

if (isset($_GET["id"]) ){
    $id = intval($_GET["id"]);

        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "paperwork_hep";

        $connection = new mysqli ($servername, $username, $password, $database);

        $sql = "DELETE FROM tblkertas_kerja WHERE id=$id";
        $connection->query($sql);

    }

    header("location: /hep_paperwork/admin/Senarai_Kertas_Kerja.php");
    exit;
?>