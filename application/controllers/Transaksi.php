<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Transaksi extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model');
        $this->load->model('Obat_model');
        $this->load->library('form_validation');
    }
    // list transaction history
    public function index()
    {
        $data['title'] = 'Transaksi';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['transaksis'] = $this->Transaksi_model->get_all();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/index', $data);
        $this->load->view('templates/footer');
    }

    // show form to add item to cart
    public function create()
    {
        $data['title'] = 'Buat Transaksi';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $data['obats'] = $this->Obat_model->get_all();

        // members: role_id = 2 (User)
        $data['members'] = $this->db->get_where('user', ['role_id' => 2, 'is_active' => 1])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/create', $data);
        $this->load->view('templates/footer');
    }

    // add selected obat to session cart
    public function add_to_cart()
    {
        $obat_id = $this->input->post('obat_id');
        $qty = (int)$this->input->post('qty');
        if (!$obat_id || $qty <= 0) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Pilih obat dan jumlah valid.</div>');
            redirect('transaksi/create');
        }

        $obat = $this->Obat_model->get($obat_id);
        if (!$obat) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Obat tidak ditemukan.</div>');
            redirect('transaksi/create');
        }

        // group-aware cart: determine group key from posted customer info
        $cart = $this->session->userdata('cart');
        if (!is_array($cart)) {
            // legacy: single array -> convert to grouped default
            $cart = [];
        }

        $user_type = $this->input->post('user_type');
        if ($user_type === 'member') {
            $member_id = $this->input->post('member_id');
            $group = 'member_' . intval($member_id);
            $cart_user = ['type' => 'member', 'member_id' => $member_id];
        } else {
            $gname = $this->input->post('guest_name');
            $gphone = $this->input->post('guest_phone');
            $key = md5(trim($gname) . '|' . trim($gphone));
            $group = 'guest_' . $key;
            $cart_user = ['type' => 'guest', 'guest_name' => $gname, 'guest_phone' => $gphone];
        }

        if (!isset($cart[$group]) || !is_array($cart[$group])) $cart[$group] = [];

        // if same obat already in group cart, increase qty
        $found = false;
        foreach ($cart[$group] as &$item) {
            if ($item['obat_id'] == $obat['id']) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        unset($item);

        if (!$found) {
            $cart[$group][] = [
                'obat_id' => $obat['id'],
                'nama' => $obat['nama'],
                'harga' => $obat['harga'],
                'qty' => $qty,
            ];
        }

        $this->session->set_userdata('cart', $cart);
        // save cart user info per group
        $cart_users = $this->session->userdata('cart_users') ?: [];
        $cart_users[$group] = $cart_user;
        $this->session->set_userdata('cart_users', $cart_users);

        // create transaction immediately for single-item submission
        $header = [
            'user_id' => null,
            'guest_name' => null,
            'guest_phone' => null,
            'qty_total' => $qty,
            'total' => $obat['harga'] * $qty,
            'created_at' => time(),
        ];
        $user_type = $this->input->post('user_type');
        if ($user_type === 'member') {
            $header['user_id'] = $this->input->post('member_id') ?: null;
        } else {
            $header['guest_name'] = $this->input->post('guest_name') ?: null;
            $header['guest_phone'] = $this->input->post('guest_phone') ?: null;
        }

        $items = [[
            'obat_id' => $obat['id'],
            'qty' => $qty,
            'harga' => $obat['harga'],
            'subtotal' => $obat['harga'] * $qty,
        ]];

        $trans_id = $this->Transaksi_model->insert_transaction($header, $items);
        if (!$trans_id) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menyimpan transaksi.</div>');
            redirect('transaksi/create');
        }

        // reduce stock
        $newstok = max(0, (int)$obat['stok'] - (int)$qty);
        $this->Obat_model->update($obat['id'], ['stok' => $newstok]);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Transaksi berhasil. ID: ' . $trans_id . '</div>');
        redirect('transaksi');
    }

    // add multiple items to cart at once
    public function add_multiple_to_cart()
    {
        $obat_ids = $this->input->post('obat_id');
        $qtys = $this->input->post('qty');

        if (!is_array($obat_ids) || !is_array($qtys)) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Data tidak valid.</div>');
            redirect('transaksi/create');
        }

        // Build transaction immediately from posted multiple items
        $user_type = $this->input->post('user_type');
        $header = [
            'user_id' => null,
            'guest_name' => null,
            'guest_phone' => null,
            'qty_total' => 0,
            'total' => 0,
            'created_at' => time(),
        ];
        if ($user_type === 'member') {
            $header['user_id'] = $this->input->post('member_id') ?: null;
        } else {
            $header['guest_name'] = $this->input->post('guest_name') ?: null;
            $header['guest_phone'] = $this->input->post('guest_phone') ?: null;
        }

        $items = [];
        foreach ($obat_ids as $i => $ob_id) {
            $ob_id = (int)$ob_id;
            $q = isset($qtys[$i]) ? (int)$qtys[$i] : 0;
            if ($ob_id <= 0 || $q <= 0) continue;
            $obat = $this->Obat_model->get($ob_id);
            if (!$obat) continue;
            $subtotal = $obat['harga'] * $q;
            $items[] = [
                'obat_id' => $obat['id'],
                'qty' => $q,
                'harga' => $obat['harga'],
                'subtotal' => $subtotal,
            ];
            $header['qty_total'] += $q;
            $header['total'] += $subtotal;
        }

        if (empty($items)) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Tidak ada item valid untuk disimpan.</div>');
            redirect('transaksi/create');
        }

        $trans_id = $this->Transaksi_model->insert_transaction($header, $items);
        if (!$trans_id) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menyimpan transaksi.</div>');
            redirect('transaksi/create');
        }

        // reduce stock
        foreach ($items as $it) {
            $ob = $this->Obat_model->get($it['obat_id']);
            if ($ob) {
                $newstok = max(0, (int)$ob['stok'] - (int)$it['qty']);
                $this->Obat_model->update($ob['id'], ['stok' => $newstok]);
            }
        }

        $this->session->set_flashdata('message', '<div class="alert alert-success">Transaksi berhasil. ID: ' . $trans_id . '</div>');
        redirect('transaksi');
    }

    // view cart
    public function cart()
    {
        $data['title'] = 'Keranjang Belanja';
        $data['user'] = $this->db->get_where('user', ['email' => $this->session->userdata('email')])->row_array();
        $raw_cart = $this->session->userdata('cart') ?: [];
        // normalize: if numeric-indexed array -> wrap into default group
        $cart_groups = [];
        if (!empty($raw_cart)) {
            $numeric = array_keys($raw_cart) === range(0, count($raw_cart) - 1);
            if ($numeric) {
                $cart_groups['default'] = $raw_cart;
            } else {
                $cart_groups = $raw_cart;
            }
        }
        $data['cart_groups'] = $cart_groups;
        $data['cart_users'] = $this->session->userdata('cart_users') ?: [];
        $data['members'] = $this->db->get_where('user', ['role_id' => 2, 'is_active' => 1])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('templates/topbar', $data);
        $this->load->view('transaksi/cart', $data);
        $this->load->view('templates/footer');
    }

    public function remove_cart($group, $index)
    {
        $cart = $this->session->userdata('cart') ?: [];
        if (isset($cart[$group]) && isset($cart[$group][$index])) {
            array_splice($cart[$group], $index, 1);
            if (empty($cart[$group])) {
                unset($cart[$group]);
                $cart_users = $this->session->userdata('cart_users') ?: [];
                unset($cart_users[$group]);
                $this->session->set_userdata('cart_users', $cart_users);
            }
            $this->session->set_userdata('cart', $cart);
        }
        redirect('transaksi');
    }

    public function update_cart($group)
    {
        $qtys = $this->input->post('qty'); // array
        $cart = $this->session->userdata('cart') ?: [];
        if (isset($cart[$group]) && is_array($qtys)) {
            foreach ($qtys as $i => $q) {
                $q = (int)$q;
                if (isset($cart[$group][$i])) {
                    if ($q > 0) $cart[$group][$i]['qty'] = $q;
                    else unset($cart[$group][$i]);
                }
            }
            // reindex group
            $cart[$group] = array_values($cart[$group]);
            if (empty($cart[$group])) {
                unset($cart[$group]);
                $cart_users = $this->session->userdata('cart_users') ?: [];
                unset($cart_users[$group]);
                $this->session->set_userdata('cart_users', $cart_users);
            }
            $this->session->set_userdata('cart', $cart);
        }
        redirect('transaksi');
    }

    public function checkout($group)
    {
        $cart = $this->session->userdata('cart') ?: [];
        if (empty($cart) || !isset($cart[$group])) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Keranjang kosong atau tidak ditemukan.</div>');
            redirect('transaksi');
        }

        $group_items = $cart[$group];

        // determine header from posted data or saved cart_users
        $cart_users = $this->session->userdata('cart_users') ?: [];
        $saved = isset($cart_users[$group]) ? $cart_users[$group] : null;

        $user_type = $this->input->post('user_type') ?: ($saved['type'] ?? 'guest');

        $header = [
            'user_id' => null,
            'guest_name' => null,
            'guest_phone' => null,
            'qty_total' => 0,
            'total' => 0,
            'created_at' => time(),
        ];

        if ($user_type === 'member') {
            $header['user_id'] = $this->input->post('member_id') ?: ($saved['member_id'] ?? null);
        } else {
            $header['guest_name'] = $this->input->post('guest_name') ?: ($saved['guest_name'] ?? null);
            $header['guest_phone'] = $this->input->post('guest_phone') ?: ($saved['guest_phone'] ?? null);
        }

        $items = [];
        foreach ($group_items as $c) {
            $subtotal = $c['harga'] * $c['qty'];
            $items[] = [
                'obat_id' => $c['obat_id'],
                'qty' => $c['qty'],
                'harga' => $c['harga'],
                'subtotal' => $subtotal,
            ];
            $header['qty_total'] += $c['qty'];
            $header['total'] += $subtotal;
        }

        $trans_id = $this->Transaksi_model->insert_transaction($header, $items);
        if (!$trans_id) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal menyimpan transaksi.</div>');
            redirect('transaksi');
        }

        // reduce stock
        foreach ($items as $it) {
            $ob = $this->Obat_model->get($it['obat_id']);
            if ($ob) {
                $newstok = max(0, (int)$ob['stok'] - (int)$it['qty']);
                $this->Obat_model->update($ob['id'], ['stok' => $newstok]);
            }
        }

        // remove this group from cart
        unset($cart[$group]);
        $this->session->set_userdata('cart', $cart);
        $cart_users = $this->session->userdata('cart_users') ?: [];
        unset($cart_users[$group]);
        $this->session->set_userdata('cart_users', $cart_users);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Checkout berhasil. ID: ' . $trans_id . '</div>');
        redirect('transaksi');
    }

    // export PDF struk
    public function export_pdf($id)
    {
        $trans = $this->Transaksi_model->get($id);
        if (!$trans) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Transaksi tidak ditemukan.</div>');
            redirect('transaksi');
        }
        $items = $this->Transaksi_model->get_items($id);

        // render HTML
        $data = ['trans' => $trans, 'items' => $items];
        $html = $this->load->view('transaksi/receipt', $data, true);

        if (!class_exists('\Dompdf\Dompdf')) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Dompdf tidak tersedia. Jalankan: composer require dompdf/dompdf</div>');
            redirect('transaksi');
        }

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A6', 'portrait');
        $dompdf->render();
        $dompdf->stream('struk_transaksi_' . $id . '.pdf', ['Attachment' => 0]);
    }
}
