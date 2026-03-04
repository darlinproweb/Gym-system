<?php
class PaymentController extends Controller
{
    public function __construct()
    {
        $this->paymentModel = $this->model('Payment');
        $this->clientModel = $this->model('Client');
        $this->settingModel = $this->model('Setting');
    }

    public function index()
    {
        $payments = $this->paymentModel->getPayments();
        $data = ['payments' => $payments];
        $this->view('payments/index', $data);
    }

    public function create($client_id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'client_id' => trim($_POST['client_id']),
                'amount' => trim($_POST['amount']),
                'payment_date' => trim($_POST['payment_date']),
                'method' => trim($_POST['method']),
                'note' => trim($_POST['note']),
                'amount_err' => ''
            ];

            if (empty($data['amount'])) {
                $data['amount_err'] = 'Por favor ingrese el monto';
            }

            if (empty($data['amount_err'])) {
                if ($this->paymentModel->addPayment($data)) {
                    // Update client membership end date
                    $client = $this->clientModel->getClientById($data['client_id']);

                    $current_end = $client->membership_end ? new DateTime($client->membership_end) : new DateTime();
                    $today = new DateTime();

                    // If membership expired long ago, start from today. Otherwise, extend from current end date
                    if ($current_end < $today) {
                        $new_end = $today->modify('+30 days')->format('Y-m-d');
                    }
                    else {
                        $new_end = $current_end->modify('+30 days')->format('Y-m-d');
                    }

                    $this->clientModel->updateMembership($client->id, $new_end);

                    $_SESSION['msg'] = 'Pago registrado y membresía actualizada';
                    $this->redirect('payment/index');
                }
                else {
                    die('Algo salió mal');
                }
            }
            else {
                $clients = $this->clientModel->getClients();
                $data['clients'] = $clients;
                $this->view('payments/create', $data);
            }
        }
        else {
            $clients = $this->clientModel->getClients();
            $defaultPrice = $this->settingModel->getSetting('monthly_price') ?? '30.00';
            $data = [
                'client_id' => $client_id,
                'clients' => $clients,
                'amount' => $defaultPrice, // Configured default price
                'payment_date' => date('Y-m-d'),
                'method' => 'Efectivo',
                'note' => '',
                'amount_err' => ''
            ];
            $this->view('payments/create', $data);
        }
    }
}
