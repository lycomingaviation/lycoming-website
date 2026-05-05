<?php
/**
 * API: Fetch seminar registrations with check-in status for admin panel.
 * Endpoint: seminarCheckinSelect.php
 */
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Access-Control-Allow-Headers, Content-Type, Access-Control-Allow-Methods, Authorization, X-Requested-With, Access-Control-Allow-Origin');

include_once 'assets/libs/class.database.php';
include_once 'assets/libs/class.session.php';
include_once 'assets/libs/tables.config.php';
include_once 'assets/libs/class.commen.php';
include_once 'assets/libs/auth.php';

error_reporting(E_ALL ^ E_NOTICE);

try {
    if (!$response_auth->success) { exit(); }

    global $database;

    $input      = json_decode(file_get_contents("php://input"), true);
    $page       = isset($input['page'])       ? (int)$input['page']           : 1;
    $limit      = isset($input['limit'])      ? (int)$input['limit']          : 10;
    $searchTerm = isset($input['searchTerm']) ? trim($input['searchTerm'])     : '';
    $fromDate   = isset($input['fromDate'])   ? trim($input['fromDate'])       : '';
    $toDate     = isset($input['toDate'])     ? trim($input['toDate'])         : '';
    $statusFilter = isset($input['entry_status']) ? trim($input['entry_status']) : '';
    $offset     = ($page - 1) * $limit;

    $tbl   = TBL_SEMINAR_REGISTRATION;
    $where = '';

    if ($searchTerm !== '') {
        $s      = $database->escape_value('%' . $searchTerm . '%');
        $where .= " AND (`name_capital` LIKE '$s' OR `email` LIKE '$s' OR `contact_number` LIKE '$s' OR `ticket_number` LIKE '$s')";
    }
    if ($fromDate !== '' && $toDate !== '') {
        $f      = $database->escape_value($fromDate);
        $t      = $database->escape_value($toDate);
        $where .= " AND DATE(`created_at`) BETWEEN '$f' AND '$t'";
    }
    if ($statusFilter !== '' && in_array($statusFilter, ['arrived', 'not_arrived'])) {
        $sf     = $database->escape_value($statusFilter);
        $where .= " AND `entry_status` = '$sf'";
    }

    $countQry   = $database->query("SELECT COUNT(*) as c FROM `$tbl` WHERE 1=1 $where");
    $totalCount = $countQry ? (int)$database->fetch_array($countQry)['c'] : 0;

    $qry    = $database->query("SELECT id, name_capital, email, contact_number, ticket_number, entry_status, entry_time, razorpay_payment_id, created_at FROM `$tbl` WHERE 1=1 $where ORDER BY id DESC LIMIT $offset, $limit");
    $master = [];

    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'id'                  => $row['id'],
                'name_capital'        => $row['name_capital'],
                'email'               => $row['email'],
                'contact_number'      => $row['contact_number'],
                'ticket_number'       => $row['ticket_number'] ?? ('LY' . str_pad($row['id'], 3, '0', STR_PAD_LEFT)),
                'entry_status'        => $row['entry_status'] ?? 'not_arrived',
                'entry_time'          => $row['entry_time'] ? date('d-m-Y H:i', strtotime($row['entry_time'])) : null,
                'razorpay_payment_id' => $row['razorpay_payment_id'],
                'created_at'          => date('d-m-Y H:i', strtotime($row['created_at'])),
            ];
        }
    }

    echo json_encode(['data' => $master, 'totalCount' => $totalCount, 'success' => true]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Something went wrong.', 'success' => false, 'exception' => $e->getMessage()]);
}
