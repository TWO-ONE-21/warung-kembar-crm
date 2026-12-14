<?php

namespace App\Controllers;

use App\Controllers\Traits\StaffSharedActionsTrait;
use App\Libraries\AutomationService;
use App\Models\ActivityLogModel;
use App\Models\MemberModel;

class CsController extends BaseController
{
    use StaffSharedActionsTrait;

    protected function staffPrefix(): string
    {
        return 'cs';
    }

    public function dashboard(): string
    {
        (new AutomationService())->runDailyAutomation(false);

        $db = db_connect();

        $totalPelanggan   = (int) (new MemberModel())->countAllResults();
        $openComplaints   = $db->tableExists('complaints')
            ? (int) $db->table('complaints')->whereIn('status', ['terbuka', 'diproses'])->countAllResults()
            : 0;
        $unreadInbox      = $db->tableExists('omnichannel_messages')
            ? (int) $db->table('omnichannel_messages')->where('status', 'baru')->countAllResults()
            : 0;
        $prospekCount     = (int) $db->table('members')->where('pipeline_stage', 'prospek')->countAllResults();
        $negosiasiCount   = (int) $db->table('members')->where('pipeline_stage', 'negosiasi')->countAllResults();
        $recentPelanggan  = (new MemberModel())->orderBy('id', 'DESC')->findAll(8);

        $recentComplaints = $db->tableExists('complaints')
            ? $db->table('complaints c')
                ->select('c.*, m.nama AS member_nama')
                ->join('members m', 'm.id = c.member_id', 'left')
                ->orderBy('c.updated_at', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray()
            : [];

        return view('cs/dashboard', $this->getStaffViewData([
            'title'            => 'Dashboard Customer Service & Sales',
            'activeMenu'       => 'dashboard',
            'totalPelanggan'   => $totalPelanggan,
            'openComplaints'   => $openComplaints,
            'unreadInbox'      => $unreadInbox,
            'prospekCount'     => $prospekCount,
            'negosiasiCount'   => $negosiasiCount,
            'recentPelanggan'  => $recentPelanggan,
            'recentComplaints' => $recentComplaints,
        ]));
    }

    public function logAktivitas(): string
    {
        $filters = [
            'module'     => trim((string) $this->request->getGet('module')),
            'actor_type' => trim((string) $this->request->getGet('actor_type')),
            'q'          => trim((string) $this->request->getGet('q')),
        ];

        $logModel = new ActivityLogModel();

        return view('shared/activity_logs', $this->getStaffViewData(array_merge([
            'title'      => 'Log Aktivitas Tim Layanan',
            'activeMenu' => 'log_aktivitas',
        ], $logModel->buildFilterViewData($filters, 120))));
    }
}
