<?php
class DashboardController extends Controller
{
    public function __construct()
    {
        $this->clientModel = $this->model('Client');
        $this->paymentModel = $this->model('Payment');
    }

    public function index()
    {
        $data = [
            'active_clients' => $this->clientModel->countActiveClients(),
            'expiring_soon' => $this->clientModel->countExpiringSoonClients(),
            'expired_clients' => $this->clientModel->countExpiredClients(),
            'current_income' => $this->paymentModel->getCurrentMonthIncome() ?? 0,
            'recent_payments' => $this->paymentModel->getRecentPayments(5)
        ];

        $this->view('dashboard/index', $data);
    }
}
