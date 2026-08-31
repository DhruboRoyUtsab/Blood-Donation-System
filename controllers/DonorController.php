<?php
/**
 * DonorController
 * Features unique to Donor users:
 *  1. Toggle availability status
 *  2. Browse open blood requests matching their blood group and pledge to donate
 *  3. View their own donation history
 */
class DonorController extends Controller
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
        $this->requireRole(['donor']);
        $user = $this->userModel->findById($_SESSION['user_id']);
        $openRequests = $this->requestModel->allOpenRequests($user['blood_group']);
        $myDonations  = $this->donationModel->allByDonor($user['id']);
        $completedCount = $this->donationModel->countCompletedByDonor($user['id']);

        $this->view('donor/dashboard', compact('user', 'openRequests', 'myDonations', 'completedCount'));
    }

    /** Feature: toggle availability on/off */
    public function toggleAvailability()
    {
        $this->requireRole(['donor']);
        $user = $this->userModel->findById($_SESSION['user_id']);
        $newStatus = $user['is_available'] ? 0 : 1;
        $this->userModel->toggleAvailability($user['id'], $newStatus);
        $_SESSION['flash_success'] = $newStatus
            ? 'You are now marked as available to donate.'
            : 'You are now marked as unavailable.';
        $this->redirect('index.php?url=donor/dashboard');
    }

    /** Feature: browse ALL open requests (not just matching blood group) */
    public function browseRequests()
    {
        $this->requireRole(['donor']);
        $filterGroup = $_GET['blood_group'] ?? null;
        $openRequests = $this->requestModel->allOpenRequests($filterGroup ?: null);
        $this->view('donor/browse_requests', compact('openRequests', 'filterGroup'));
    }

    /** Feature: pledge to donate for a specific request */
    public function pledge($requestId)
    {
        $this->requireRole(['donor']);
        if (!$requestId) {
            $this->redirect('index.php?url=donor/browseRequests');
        }
        $ok = $this->donationModel->create($_SESSION['user_id'], (int) $requestId);
        $_SESSION[$ok ? 'flash_success' : 'flash_error'] = $ok
            ? 'Thank you! Your pledge has been recorded. The requester will be able to see your contact info.'
            : 'You have already pledged for this request.';
        $this->redirect('index.php?url=donor/dashboard');
    }

    /** Feature: donation history */
    public function history()
    {
        $this->requireRole(['donor']);
        $myDonations = $this->donationModel->allByDonor($_SESSION['user_id']);
        $this->view('donor/history', compact('myDonations'));
    }
}
