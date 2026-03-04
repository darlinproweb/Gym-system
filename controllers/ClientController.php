<?php
class ClientController extends Controller
{
    public function __construct()
    {
        $this->clientModel = $this->model('Client');
        $this->paymentModel = $this->model('Payment');
        $this->settingModel = $this->model('Setting');
    }

    public function index()
    {
        $clients = $this->clientModel->getClients();
        $data = ['clients' => $clients];
        $this->view('clients/index', $data);
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'phone' => trim($_POST['phone']),
                'age' => trim($_POST['age']),
                'join_date' => trim($_POST['join_date']),
                'photo' => '',
                'name_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Por favor ingrese el nombre';
            }

            if (empty($data['name_err'])) {
                $clientId = $this->clientModel->addClient($data);
                if ($clientId) {
                    $defaultPrice = $this->settingModel->getSetting('monthly_price') ?? '30.00';
                    // Registrar automáticamente el primer pago
                    $paymentData = [
                        'client_id' => $clientId,
                        'amount' => $defaultPrice, // Precio desde configuracion
                        'payment_date' => $data['join_date'],
                        'method' => 'Efectivo',
                        'note' => 'Pago automático de primera inscripción'
                    ];
                    $this->paymentModel->addPayment($paymentData);

                    // Actualizar fecha de vencimiento (30 días)
                    $new_end = (new DateTime($data['join_date']))->modify('+30 days')->format('Y-m-d');
                    $this->clientModel->updateMembership($clientId, $new_end);

                    $_SESSION['msg'] = 'Cliente agregado y primer pago registrado exitosamente';
                    $this->redirect('client/index');
                }
                else {
                    die('Algo salió mal al crear el cliente');
                }
            }
            else {
                $this->view('clients/create', $data);
            }
        }
        else {
            $data = [
                'name' => '',
                'phone' => '',
                'age' => '',
                'join_date' => date('Y-m-d'),
                'name_err' => ''
            ];
            $this->view('clients/create', $data);
        }
    }

    public function show($id)
    {
        $client = $this->clientModel->getClientById($id);
        $payments = $this->paymentModel->getPaymentsByClient($id);

        $data = [
            'client' => $client,
            'payments' => $payments
        ];

        $this->view('clients/show', $data);
    }

    public function edit($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'phone' => trim($_POST['phone']),
                'age' => trim($_POST['age']),
                'photo' => '',
                'name_err' => ''
            ];

            if (empty($data['name'])) {
                $data['name_err'] = 'Por favor ingrese el nombre';
            }

            if (empty($data['name_err'])) {
                if ($this->clientModel->updateClient($data)) {
                    $_SESSION['msg'] = 'Cliente actualizado exitosamente';
                    $this->redirect('client/index');
                }
                else {
                    die('Algo salió mal');
                }
            }
            else {
                $this->view('clients/edit', $data);
            }
        }
        else {
            $client = $this->clientModel->getClientById($id);
            $data = [
                'id' => $id,
                'name' => $client->name,
                'phone' => $client->phone,
                'age' => $client->age,
                'name_err' => ''
            ];
            $this->view('clients/edit', $data);
        }
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if ($this->clientModel->deleteClient($id)) {
                $_SESSION['msg'] = 'Cliente eliminado exitosamente';
                $this->redirect('client/index');
            }
            else {
                die('Algo salió mal');
            }
        }
    }
}
