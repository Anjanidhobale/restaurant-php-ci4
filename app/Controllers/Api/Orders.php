<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class Orders extends BaseController
{
    private function jsonResponse($data, int $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setContentType('application/json')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('X-Frame-Options', 'DENY')
            ->setJSON($data);
    }

    private function fetchOrderData(int $orderId): array
    {
        $db = Database::connect();

        $items = $db->query("
            SELECT oh.id, oh.item_id, mi.name AS item_name,
                   c.name AS category, oh.size, oh.price,
                   oh.qty, oh.total, oh.order_status
            FROM order_history oh
            LEFT JOIN menu_items mi ON oh.item_id = mi.id
            LEFT JOIN categories c ON mi.cat_id = c.id
            WHERE oh.order_id = ?
        ", [$orderId])->getResultArray();

        $payments = $db->query("
            SELECT payment_id, payment_date, amount_due, tips,
                   discount, total_paid, payment_type, payment_status
            FROM payments
            WHERE order_id = ?
        ", [$orderId])->getResultArray();

        $orderTotal = round(array_sum(array_column($items, 'total')), 4);
        $totalPaid  = round(array_sum(array_column($payments, 'total_paid')), 4);

        return [
            'order_id'    => $orderId,
            'items'       => $items,
            'payments'    => $payments,
            'order_total' => $orderTotal,
            'total_paid'  => $totalPaid,
            'balance'     => round($orderTotal - $totalPaid, 4),
        ];
    }

    public function index()
    {
        try {
            $db = Database::connect();

            $rows = $db->query(
                "SELECT DISTINCT order_id, order_date FROM order_history ORDER BY order_id"
            )->getResultArray();

            $orders = [];
            foreach ($rows as $row) {
                $data = $this->fetchOrderData((int)$row['order_id']);
                $orders[] = array_merge([
                    'order_date' => $row['order_date'],
                ], $data);
            }

            return $this->jsonResponse([
                'success' => true,
                'count'   => count($orders),
                'orders'  => $orders,
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'error'   => $e->getMessage()
            ], 500);
        }
    }

    public function show($orderId = null)
    {
        try {
            $orderId = (int)$orderId;
            if ($orderId <= 0) {
                return $this->jsonResponse([
                    'success' => false,
                    'error'   => 'Invalid order ID'
                ], 400);
            }

            $db  = Database::connect();
            $row = $db->query(
                "SELECT DISTINCT order_id, order_date FROM order_history WHERE order_id = ?",
                [$orderId]
            )->getRowArray();

            if (!$row) {
                return $this->jsonResponse([
                    'success' => false,
                    'error'   => "Order {$orderId} not found"
                ], 404);
            }

            $data = $this->fetchOrderData($orderId);
            $data['order_date'] = $row['order_date'];

            return $this->jsonResponse([
                'success' => true,
                'order'   => $data
            ]);
        } catch (\Exception $e) {
            return $this->jsonResponse([
                'success' => false,
                'error'   => $e->getMessage()
            ], 500);
        }
    }
}