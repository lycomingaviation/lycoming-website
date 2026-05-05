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

    $searchTerm = isset($input['searchTerm']) ? trim($input['searchTerm']) : '';
    $fromDate = isset($input['fromDate']) ? trim($input['fromDate']) : '';
    $toDate = isset($input['toDate']) ? trim($input['toDate']) : '';

    $where = "";
    if ($searchTerm !== '') {
        $searchTermEscaped = $database->escape_value("%" . $searchTerm . "%");
        $where = "AND (`name_capital` LIKE '$searchTermEscaped' OR `email` LIKE '$searchTermEscaped' OR `contact_number` LIKE '$searchTermEscaped' OR `location` LIKE '$searchTermEscaped' OR `qualification` LIKE '$searchTermEscaped')";
    }
    if ($fromDate !== '' && $toDate !== '') {
        $fromDateEsc = $database->escape_value($fromDate);
        $toDateEsc = $database->escape_value($toDate);
        $where .= " AND DATE(`created_at`) BETWEEN '$fromDateEsc' AND '$toDateEsc'";
    }

    $tbl = TBL_SEMINAR_REGISTRATION;
    $sql = "SELECT id, name_capital, email, qualification, contact_number, location, in_12th, looking_for, cpl_knowledge_rating, cabin_crew_knowledge_rating, ground_staff_knowledge_rating, why_participate, previous_experience, guest_relationship, how_know_event, attended_2024_event, razorpay_payment_id, razorpay_order_id, ticket_path, created_at FROM `$tbl` WHERE 1=1 $where ORDER BY `id` DESC";
    $qry = $database->query($sql);
    $master = [];

    if ($qry) {
        $i = 1;
        while ($row = $database->fetch_array($qry)) {
            $master[] = [
                'sno' => $i,
                'name_capital' => $row['name_capital'],
                'email' => $row['email'],
                'qualification' => $row['qualification'],
                'contact_number' => $row['contact_number'],
                'location' => $row['location'],
                'in_12th' => $row['in_12th'],
                'looking_for' => $row['looking_for'],
                'cpl_knowledge_rating' => $row['cpl_knowledge_rating'],
                'cabin_crew_knowledge_rating' => $row['cabin_crew_knowledge_rating'],
                'ground_staff_knowledge_rating' => $row['ground_staff_knowledge_rating'],
                'why_participate' => $row['why_participate'],
                'previous_experience' => $row['previous_experience'],
                'guest_relationship' => $row['guest_relationship'],
                'how_know_event' => $row['how_know_event'],
                'attended_2024_event' => $row['attended_2024_event'],
                'razorpay_payment_id' => $row['razorpay_payment_id'],
                'razorpay_order_id' => $row['razorpay_order_id'],
                'ticket_path' => $row['ticket_path'],
                'created_at' => date('d-m-Y H:i', strtotime($row['created_at'])),
            ];
            $i++;
        }

        echo json_encode([
            "data" => $master,
            "success" => true
        ]);
    } else {
        echo json_encode([
            'error' => 'Failed to retrieve event registrations.',
            'success' => false,
            'Status' => 500
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        'error' => 'Something went wrong. Please try again later.',
        'success' => false,
        'Status' => 500,
        'exception' => $e->getMessage()
    ]);
}
