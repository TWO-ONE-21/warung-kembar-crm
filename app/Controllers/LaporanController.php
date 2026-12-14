<?php

namespace App\Controllers;

use App\Models\ArusKasModel;
use App\Models\HutangPelangganModel;
use App\Models\KulakanStokModel;
use App\Models\KuponModel;
use App\Models\RfmAnalyticsModel;
use App\Models\TargetPenjualanModel;

class LaporanController extends BaseController
{
    public function index(): string
    {
        return view('owner/laporan', $this->buildData());
    }

    public function cetak(): string
    {
        return view('laporan/cetak_laporan', $this->buildData());
    }

    private function buildData(): array
    {
        $startDate = (string) ($this->request->getGet('start_date') ?: date('Y-m-01'));
        $endDate   = (string) ($this->request->getGet('end_date') ?: date('Y-m-t'));
        $channel   = (string) ($this->request->getGet('channel') ?: 'all');

        $rfmModel  = new RfmAnalyticsModel();
        $matrix    = $rfmModel->getCustomerMatrix();
        $report    = $rfmModel->getLaporanPenjualan($startDate, $endDate, $channel);
        $kasSummary = (new ArusKasModel())->getSummary($startDate, $endDate);
        $kulakanTot = (new KulakanStokModel())->getTotalKulakan($startDate, $endDate);
        $hutangSum  = (new HutangPelangganModel())->getSummary();

        $tahun = (int) date('Y', strtotime($endDate));
        $bulan = (int) date('n', strtotime($endDate));

        return $this->getStaffViewData([
            'title'         => 'Laporan Penjualan & Rekap Keuangan Bulanan',
            'activeMenu'    => 'laporan',
            'startDate'     => $startDate,
            'endDate'       => $endDate,
            'channel'       => $channel,
            'report'        => $report,
            'kpis'          => $rfmModel->getOwnerKpis($matrix),
            'segments'      => $rfmModel->getSegmentDistribution($matrix),
            'promos'        => (new KuponModel())->orderBy('terpakai', 'DESC')->findAll(),
            'kasSummary'    => $kasSummary,
            'totalKulakan'  => $kulakanTot,
            'hutangSummary' => $hutangSum,
            'monthTarget'   => (new TargetPenjualanModel())->getTargetFor($tahun, $bulan),
            'profil'        => toko_profil(),
        ]);
    }
}
