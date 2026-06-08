<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Mdata;
use \Mpdf\Mpdf as PDF;

class Utama extends Controller
{
    public function dataRawu()
    {
        return view("home", ["page" => "dataRaw"]);
    }

    public function informasi()
    {
        return view("home", ["page" => "informasi"]);
    }

    public function cuaca()
    {
        return view("home", ["page" => "cuaca"]);
    }

    public function tentang()
    {
        return view("home", ["page" => "tentang"]);
    }

    public function index()
    {
        $md = new Mdata();
        $dtx = $md->getRekap();

        return view("home", [
            "page" => "beranda",
            "rekap" => $dtx
        ]);
    }

    public function data()
    {
        $md = new Mdata();

        $x["dtpengarang"] = $md->getPengarang();
        $x["dtpenerbit"] = $md->getPenerbit();
        $x["page"] = "data";

        return view("home", $x);
    }

    public function datatampil()
    {
        return $this->data();
    }

    public function ambilBuku()
    {
        $md = new Mdata();
        $dtx = $md->getBukuAll();

        return response()->json($dtx);
    }

    public function detailBuku($kode)
    {
        $md = new Mdata();
        $dtx = $md->getBukuByKode($kode);

        return response()->json($dtx);
    }

    public function addData(Request $z)
    {
        $kode = $z->input("a");
        $judul = $z->input("b");
        $pengarang = $z->input("c");
        $penerbit = $z->input("d");
        $tahun = $z->input("e");
        $isbn = $z->input("f");
        $rak = $z->input("g");

        $md = new Mdata();
        $proses = $md->addMData($kode, $judul, $pengarang, $penerbit, $tahun, $isbn, $rak);

        if ($proses) {
            return response()->json([
                "kode" => "01",
                "pesan" => "Data Buku Berhasil Ditambahkan"
            ]);
        } else {
            return response()->json([
                "kode" => "00",
                "pesan" => "Data Buku Gagal Ditambahkan"
            ]);
        }
    }

    public function updateData(Request $z)
    {
        $kode = $z->input("a");
        $judul = $z->input("b");
        $pengarang = $z->input("c");
        $penerbit = $z->input("d");
        $tahun = $z->input("e");
        $isbn = $z->input("f");
        $rak = $z->input("g");

        $md = new Mdata();
        $proses = $md->updateBuku($kode, $judul, $pengarang, $penerbit, $tahun, $isbn, $rak);

        if ($proses >= 0) {
            return response()->json([
                "kode" => "01",
                "pesan" => "Data Buku Berhasil Diupdate"
            ]);
        } else {
            return response()->json([
                "kode" => "00",
                "pesan" => "Data Buku Gagal Diupdate"
            ]);
        }
    }

    public function deleteData(Request $z)
    {
        $id = $z->input("idx");

        $md = new Mdata();
        $proses = $md->deleteBuku($id);

        if ($proses) {
            return response()->json([
                "kode" => "01",
                "pesan" => "Data Buku Berhasil Dihapus"
            ]);
        } else {
            return response()->json([
                "kode" => "00",
                "pesan" => "Data Buku Gagal Dihapus"
            ]);
        }
    }

    public function apicuaca()
    {
        $adm4 = "35.17.09.2014";

        $res = Http::get("https://api.bmkg.go.id/publik/prakiraan-cuaca", [
            "adm4" => $adm4
        ])->json();

        foreach ($res['data'][0]['cuaca'] as &$group) {
            foreach ($group as &$item) {
                $tanggal = explode(" ", $item['local_datetime'])[0];
                $item['tanggal_indo'] = tanggal_indo($tanggal);
                $item['wd'] = arah_indo($item['wd']);
                $item['wd_to'] = arah_indo($item['wd_to']);
            }
        }

        return response()->json($res);
    }

    public function cetakStatis () {
        $mpdf = new PDF (['mode'=>'utf-8' , 'format'=>'A4', 'orientation'=>'P']);
        $mpdf->SetFooter('hal {PAGENO}');
        $mpdf->SetAuthor ('Laravel Project Pratikum');
        $mpdf->WriteHTML ("
         <h2 style='text-align: center;'>PDF Statis</h2>
         <p style='text-align: justify;'>mPDF (mPDF) adalah sebuah library PHP yang digunakan untuk
          menghasilkan file PDF secara otomatis dari HTML dan CSS. Library ini sangat populer karena 
          mudah digunakan, mendukung berbagai gaya (style), dan memiliki dokumentasi yang cukup lengkap. 
          Awalnya dibuat sebagai modifikasi dari FPDF dan HTML2FPDF, namun kini berkembang menjadi library 
          mandiri dengan engine parser CSS sendiri. Tujuannya adalah memungkinkan konversi HTML + CSS standar 
          web menjadi PDF berkualitas tinggi tanpa perlu software tambahan.</p>
        ");
        $mpdf->Output('docPDF.pdf','I');
    }

    public function cetakBuku (Request $xyz){
        $mpdf =new PDF (['mode'=>'utf-8' , 'format'=>[210, 330], 'orientation'=>'L']);
        $mpdf->SetFooter('hal {PAGENO}');
        $mpdf->SetAuthor ('Laravel Project Pratikum');
        $mx = new Mdata();
        $dt = $mx->getBukuall();
        $mpdf -> WriteHTML(view("cetak", ["dtbk"=>$dt]));
        $mpdf ->Output('docPDF_buku.pdf',"I");
        
    }
}