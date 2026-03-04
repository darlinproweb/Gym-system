<?php
class ReportController extends Controller
{
    public function __construct()
    {
        $this->clientModel = $this->model('Client');
        $this->paymentModel = $this->model('Payment');
    }

    public function index()
    {
        $this->view('reports/index', []);
    }

    public function expired()
    {
        $clients = $this->clientModel->getClients();
        // Filtrar solo los vencidos
        $expired = array_filter($clients, function ($c) {
            return $c->membership_end != null && strtotime($c->membership_end) < strtotime(date('Y-m-d'));
        });

        $data = ['clients' => $expired, 'title' => 'Clientes Vencidos'];
        $this->view('reports/expired', $data);
    }
}
