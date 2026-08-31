<?php
/**
 * AdminController
 * Features unique to Admin users:
 *  1. View system-wide statistics
 *  2. Manage users (block/unblock any donor or requester)
 *  3. View & moderate every blood request in the system
 */
class AdminController extends Controller
{
    private User $userModel;
    private BloodRequest $requestModel;
    private Donation $donationModel;

    public function __construct()
    {
        $this->userModel     = new User();
        $this->requestModel  = new BloodRequest();
        $this->donationModel = new Donation();
    }

    public function dashboard()
    {
        $this->requireRole(['admin']);

        $stats = [
            'total_donors'     => $this->userModel->countByRole('donor'),
            'total_requesters' => $this->userModel->countByRole('requester'),
            'pending_requests' => $this->requestModel->countByStatus('pending'),
            'fulfilled_requests' => $this->requestModel->countByStatus('fulfilled'),
            'total_donations'  => $this->donationModel->countAll(),
        ];

        $recentRequests = array_slice($this->requestModel->allRequests(), 0, 5);

        $this->view('admin/dashboard', compact('stats', 'recentRequests'));
    }

    /** Feature: manage all users */
    public function manageUsers()
    {
        $this->requireRole(['admin']);
        $users = $this->userModel->allUsers();
        $this->view('admin/manage_users', compact('users'));
    }

    /** Feature: block / unblock a user */
    public function toggleUserStatus($id)
    {
        $this->requireRole(['admin']);
        $user = $this->userModel->findById((int) $id);
        if ($user && $user['role'] !== 'admin') {
            $newStatus = $user['status'] === 'active' ? 'blocked' : 'active';
            $this->userModel->setStatus((int) $id, $newStatus);
            $_SESSION['flash_success'] = "User has been {$newStatus}.";
        }
        $this->redirect('index.php?url=admin/manageUsers');
    }

    /** Feature: view & moderate every blood request */
    public function manageRequests()
    {
        $this->requireRole(['admin']);
        $requests = $this->requestModel->allRequests();
        $this->view('admin/manage_requests', compact('requests'));
    }

    public function cancelRequest($id)
    {
        $this->requireRole(['admin']);
        $this->requestModel->updateStatus((int) $id, 'cancelled');
        $_SESSION['flash_success'] = 'Request has been cancelled by admin.';
        $this->redirect('index.php?url=admin/manageRequests');
    }
}
