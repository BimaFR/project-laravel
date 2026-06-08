<style>
    table, th, td {
        border: 1px solid; padding: 5px;
    }
    .warna {background-color: maroon; color: white;}
</style>
<h1 style="text-align: center">Data Buku</h1>
<table style="border-collapse: collapse; width: 100%;">
    <tr>
        <td style="width:5%;" class="warna">No</td>
        <td style="width:6%;" class="warna">Kode Buku</td>
        <td style="width:30%;" class="warna">Judul</td>
        <td style="width:20%;" class="warna">Pengarang</td>
        <td style="width:20%;" class="warna">Penerbit</td>
        <td style="width:10%;" class="warna">ISBN</td>
        <td style="width:8%;" class="warna">Tahun Terbit</td>
        <td style="width:5%;" class="warna">Rak</td>
        
    </tr>
    <?php
        $no = 0;
        foreach($dtbk as $k){
        $no++;
        $id = $k -> Kode_Buku;
        $jdl = $k -> Judul;
        $pg = $k -> Pengarang;
        $pn = $k -> Penerbit;
        $isbn = $k -> ISBN;
        $thn = $k -> Tahun_Terbit;
        $rk = $k -> Rak;
        echo"<tr>
            <td>$no</td>
            <td>$id</td>
            <td>$jdl</td>
            <td>$pg</td>
            <td>$pn</td>
            <td>$isbn</td>
            <td>$thn</td>
            <td>$rk</td>
        </tr>";
        };
    ?>
</table>