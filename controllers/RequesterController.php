<?php
/**
 * RequesterController
 * Features unique to Requester users:
 *  1. Create a new blood request
 *  2. Search the donor directory directly by blood group
 *  3. Track status of their requests + see which donors pledged
 */
class RequesterController extends Controller
{
    private BloodRequest $requestModel;
    private User $userModel;
    private Donation $donationModel;

    public function __construct()
    {
        $this->requestModel  = new BloodRequest();
        $this->userModel     = new User();
        $this->donationModel = new Donation();
    }

    public function dashboard()
    {
        $this->requireRole(['requester']);
        $myRequests = $this->requestModel->allByRequester($_SESSION['user_id']);
        $this->view('requester/dashboard', compact('myRequests'));
    }

    /** Feature: create a new blood request */
    public function createRequest()
    {
        $this->requireRole(['requester']);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'requester_id'     => $_SESSION['user_id'],
                'patient_name'     => trim($_POST['patient_name'] ?? ''),
                'blood_group'      => $_POST['blood_group'] ?? '',
                'units_needed'     => (int) ($_POST['units_needed'] ?? 1),
                'hospital'         => trim($_POST['hospital'] ?? ''),
                'urgency'          => $_POST['urgency'] ?? 'medium',
                'additional_info'  => trim($_POST['additional_info'] ?? ''),
            ];

            if ($data['patient_name'] === '' || $data['hospital'] === '' || $data['blood_group'] === '') {
                $errors[] = 'Patient name, hospital and blood group are required.';
            }
            if ($data['units_needed'] < 1) {
                $errors[] = 'Units needed must be at least 1.';
            }

            if (empty($errors)) {
                $this->requestModel->create($data);
                $_SESSION['flash_success'] = 'Blood request posted successfully.';
                $this->redirect('index.php?url=requester/dashboard');
            }
        }

        $this->view('requester/create_request', compact('errors'));
    }

    /** Feature: view a single request + which donors pledged for it */
    public function viewRequest($id)
    {
        $this->requireRole(['requester']);
        $request = $this->requestModel->findById((int) $id);
        if (!$request || $request['requester_id'] != $_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Request not found.';
            $this->redirect('index.php?url=requester/dashboard');
        }
        $pledges = $this->donationModel->allByRequest((int) $id);
        $this->view('requester/view_request', compact('request', 'pledges'));
    }

    /** Feature: mark a request fulfilled/cancelled */
    public function updateStatus($id)
    {
        $this->requireRole(['requester']);
        $status = $_POST['status'] ?? '';
        $request = $this->requestModel->findById((int) $id);
        if ($request && $request['requester_id'] == $_SESSION['user_id']
            && in_array($status, ['fulfilled', 'cancelled'], true)) {
            $this->requestModel->updateStatus((int) $id, $status);
            $_SESSION['flash_success'] = 'Request status updated.';
        }
        $this->redirect('index.php?url=requester/viewRequest/' . $id);
    }

    /** Feature: search donor directory by blood group */
    public function searchDonors()
    {
        $this->requireRole(['requester']);
        $bloodGroup = $_GET['blood_group'] ?? null;
        $donors = $this->userModel->findAvailableDonors($bloodGroup ?: null);
        $this->view('requester/search_donors', compact('donors', 'bloodGroup'));
    }
}
