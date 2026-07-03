<?php

require_once '../vendor/autoload.php';

include "../config/Database.php";

use Dompdf\Dompdf;

$db = new Database();
$conn = $db->koneksi;

$query = "SELECT * FROM event ORDER BY id_event ASC";

$data = mysqli_query($conn, $query);

$html = '

<h2 style="text-align:center;">
Laporan Data Event
</h2>

<table
border="1"
cellpadding="8"
cellspacing="0"
width="100%">

<tr>

<th>No</th>
<th>Peserta</th>
<th>Event</th>
<th>Tanggal</th>
<th>Lokasi</th>

</tr>

';

$no = 1;

while ($row = mysqli_fetch_assoc($data)) {

$html .= '

<tr>

<td>'.$no++.'</td>

<td>'.$row['nama_peserta'].'</td>

<td>'.$row['nama_event'].'</td>

<td>'.$row['tanggal'].'</td>

<td>'.$row['lokasi'].'</td>

</tr>

';

}

$html .= "</table>";

$dompdf = new Dompdf();

$dompdf->loadHtml($html);

$dompdf->setPaper('A4','portrait');

$dompdf->render();

$dompdf->stream("Laporan_Event.pdf", array("Attachment"=>false));

?>