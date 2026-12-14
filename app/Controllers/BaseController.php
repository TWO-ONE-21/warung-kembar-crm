<?php

namespace App\Controllers;

use App\Libraries\Keranjang;
use App\Models\HutangPelangganModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    protected $helpers = ['form', 'url', 'session', 'crm'];

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    protected function getPublicViewData(array $extra = []): array
    {
        $session        = session();
        $memberLoggedIn = (bool) $session->get('member_logged_in');
        $memberId       = (int) $session->get('member_id');
        $memberData     = null;
        $unreadNotif    = 0;
        $sisaBonMember  = 0;

        if ($memberLoggedIn && $memberId > 0) {
            $memberData = (new MemberModel())->find($memberId);
            if ($memberData) {
                $unreadNotif   = (new NotifikasiModel())->countUnread('member', $memberId);
                $sisaBonMember = (new HutangPelangganModel())->getMemberActiveDebt($memberId);
            } else {
                $memberLoggedIn = false;
            }
        }

        $keranjang = new Keranjang();

        return array_merge([
            'profilToko'     => toko_profil(),
            'memberLoggedIn' => $memberLoggedIn,
            'memberData'     => $memberData,
            'staffLoggedIn'  => (bool) $session->get('staff_logged_in'),
            'staffRole'      => (string) $session->get('role'),
            'cartItems'      => $keranjang->getItemList(),
            'cartTotalQty'   => $keranjang->getTotalQty(),
            'cartSubtotal'   => $keranjang->getSubtotal(),
            'unreadNotif'    => $unreadNotif,
            'sisaBonMember'  => $sisaBonMember,
            'activeMenu'     => '',
        ], $extra);
    }

    protected function getStaffViewData(array $extra = []): array
    {
        $session = session();
        $role    = strtolower((string) $session->get('role'));
        $staffId = (int) $session->get('staff_id');
        $prefix  = match ($role) {
            'owner' => 'owner',
            'cs'    => 'cs',
            default => 'admin',
        };

        return array_merge([
            'profilToko'  => toko_profil(),
            'staffId'     => $staffId,
            'staffNama'   => (string) ($session->get('staff_nama') ?? 'Staff'),
            'staffRole'   => $role,
            'routePrefix' => $prefix,
            'unreadNotif' => (new NotifikasiModel())->countUnread($role, $staffId),
            'activeMenu'  => '',
        ], $extra);
    }
}
