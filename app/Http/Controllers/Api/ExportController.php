<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ElectricPole;
use App\Models\Lampu;
use App\Models\Cctv;
use App\Models\Iot;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function exportElectricPoles()
    {
        $fileName = 'electric_poles_' . date('Y-m-d') . '.csv';
        $poles = ElectricPole::with(['lampus', 'cctvs', 'iots'])->get();
        
        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName"];
        $columns = [
            'No/Kode Tiang', 'Provinsi', 'Kota/Kab', 'Kecamatan', 'Kelurahan', 
            'Alamat', 'Lat Lang', 'Photos', 'Keterangan', 
            'Kode Lampu', 'Kode CCTV', 'Kode IoT'
        ];

        return new StreamedResponse(function() use($poles, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($poles as $pole) {
                fputcsv($file, [
                    $pole->kode,
                    $pole->provinsi,
                    $pole->kota_kabupaten,
                    $pole->kecamatan,
                    $pole->kelurahan_desa,
                    $pole->alamat,
                    $pole->koordinat,
                    is_array($pole->foto_urls) ? implode('|', $pole->foto_urls) : '',
                    $pole->keterangan,
                    $pole->lampus->pluck('kode')->implode(', '),
                    $pole->cctvs->pluck('kode')->implode(', '),
                    $pole->iots->pluck('kode')->implode(', '),
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }

    public function exportChildItems(Request $request)
    {
        $type = $request->query('type', 'lampu'); // default value
        
        $modelMap = [
            'lampu' => Lampu::class,
            'cctv'  => Cctv::class,
            'iot'   => Iot::class,
        ];

        if (!array_key_exists($type, $modelMap)) {
            return response()->json(['message' => 'Tipe tidak valid'], 400);
        }

        $modelClass = $modelMap[$type];
        $items = $modelClass::with('electricPole')->get();

        $fileName = "export_{$type}_" . date('Y-m-d') . ".csv";
        $headers = ["Content-type" => "text/csv", "Content-Disposition" => "attachment; filename=$fileName"];

        return new StreamedResponse(function() use($items, $type) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID/Kode '.$type, 'Kode Tiang', 'Provinsi', 'Kota/Kab', 'Kecamatan', 'Kelurahan', 'Alamat', 'Lat Lang', 'Photos']);

            foreach ($items as $item) {
                $pole = $item->electricPole;
                fputcsv($file, [
                    $item->kode,
                    $pole->kode ?? '-',
                    $pole->provinsi ?? '-',
                    $pole->kota_kabupaten ?? '-',
                    $pole->kecamatan ?? '-',
                    $pole->kelurahan_desa ?? '-',
                    $pole->alamat ?? '-',
                    $pole->koordinat ?? '-',
                    is_array($item->foto_urls) ? implode('|', $item->foto_urls) : '',
                ]);
            }
            fclose($file);
        }, 200, $headers);
    }
}