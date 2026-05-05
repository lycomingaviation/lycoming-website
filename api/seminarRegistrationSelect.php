<?php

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
    if (!$response_auth->success) {
        exit();
    }

    global $database, $db;

    $input = json_decode(file_get_contents("php://input"), true);

    $page          = isset($input['page'])          ? (int)$input['page']            : 1;
    $limit         = isset($input['limit'])         ? (int)$input['limit']           : 10;
    $searchTerm    = isset($input['searchTerm'])    ? trim($input['searchTerm'])      : '';
    $fromDate      = isset($input['fromDate'])      ? trim($input['fromDate'])        : '';
    $toDate        = isset($input['toDate'])        ? trim($input['toDate'])          : '';
    $paymentStatus = isset($input['paymentStatus']) ? trim($input['paymentStatus'])   : '';
    $offset        = ($page - 1) * $limit;

    $where = "";
    if ($searchTerm !== '') {
        $searchTermEscaped = $database->escape_value("%" . $searchTerm . "%");
        $where = "AND (`name_capital` LIKE '$searchTermEscaped' OR `email` LIKE '$searchTermEscaped' OR `contact_number` LIKE '$searchTermEscaped' OR `location` LIKE '$searchTermEscaped' OR `qualification` LIKE '$searchTermEscaped' OR `ticket_number` LIKE '$searchTermEscaped')";
    }
    if ($fromDate !== '' && $toDate !== '') {
        $fromDateEsc = $database->escape_value($fromDate);
        $toDateEsc   = $database->escape_value($toDate);
        $where .= " AND DATE(`created_at`) BETWEEN '$fromDateEsc' AND '$toDateEsc'";
    }
    if (in_array($paymentStatus, ['pending', 'paid', 'failed'], true)) {
        $safeStatus = $database->escape_value($paymentStatus);
        $where .= " AND `payment_status` = '$safeStatus'";
    }

    $tbl = TBL_SEMINAR_REGISTRATION;

    $countSql = "SELECT COUNT(*) as totalCount FROM `$tbl` WHERE 1=1 $where";
    $countQry = $database->query($countSql);
    $totalCount = ($countQry) ? (int)$database->fetch_array($countQry)['totalCount'] : 0;

    $sql = "SELECT * FROM `$tbl` WHERE 1=1 $where ORDER BY `id` DESC LIMIT $offset, $limit";
    $qry = $database->query($sql);
    $master = [];

    if ($qry) {
        while ($row = $database->fetch_array($qry)) {
            $ticketKey = hash('sha256', $row['id'] . $row['email'] . (defined('JWT_SECRET_KEY') ? JWT_SECRET_KEY : 'lycoming'));
            $baseUrl   = defined('BASE_URL') ? rtrim(BASE_URL, '/') : 'http://localhost/pro/lycoming/lycoming-website';
            $master[] = [
                'id'                          => $row['id'],
                'name_capital'                => $row['name_capital'],
                'email'                       => $row['email'],
                'qualification'               => $row['qualification'],
                'contact_number'              => $row['contact_number'],
                'location'                    => $row['location'],
                'in_12th'                     => $row['in_12th'],
                'looking_for'                 => $row['looking_for'],
                'cpl_knowledge_rating'        => $row['cpl_knowledge_rating'],
                'cabin_crew_knowledge_rating' => $row['cabin_crew_knowledge_rating'],
                'ground_staff_knowledge_rating' => $row['ground_staff_knowledge_rating'],
                'why_participate'             => $row['why_participate'],
                'previous_experience'         => $row['previous_experience'],
                'guest_relationship'          => $row['guest_relationship'],
                'how_know_event'              => $row['how_know_event'],
                'attended_2024_event'         => $row['attended_2024_event'],
                'razorpay_payment_id'         => $row['razorpay_payment_id'],
                'razorpay_order_id'           => $row['razorpay_order_id'],
                'payment_status'              => $row['payment_status'] ?? 'pending',
                'ticket_number'               => $row['ticket_number'] ?? '',
                'ticket_path'                 => $row['ticket_path'],
                'created_at'                  => date('d-m-Y H:i', strtotime($row['created_at'])),
                'entry_status'                => $row['entry_status'],
                'ticket_key'                  => $ticketKey,
                'ticket_url'                  => $baseUrl . '/view-ticket.php?id=' . $row['id'] . '&key=' . $ticketKey,
                'balance_details'             => ($row['payment_status'] ?? '') === 'paid' ? 'Paid: 299 | Bal: 0' : 'Paid: 0 | Bal: 299',
            ];
        }

        echo json_encode([
            "data"       => $master,
            "totalCount" => $totalCount,
            "success"    => true
        ]);
    } else {
        echo json_encode([
            'error'   => 'Failed to retrieve event registrations.',
            'success' => false,
            'Status'  => 500
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'error'     => 'Something went wrong. Please try again later.',
        'success'   => false,
        'Status'    => 500,
        'exception' => $e->getMessage()
    ]);
}
