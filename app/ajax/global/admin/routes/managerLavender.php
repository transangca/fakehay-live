<?php
/**
 * @author Vương Thanh Diệu
 */
require $_SERVER['DOCUMENT_ROOT'].'/config/database.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'GET') 
{
    $action = isset($_GET['action']) ? $_GET['action'] : '';
    switch ($action) 
    {
        case 'userList':
            require __DIR__.'/userList.php';
            break;
        case 'billList':
            require __DIR__.'/billList.php';
            break;
        case 'logList':
            require __DIR__.'/logList.php';
            break;
        case 'bankList':
            require __DIR__.'/bankList.php';
            break;
        case 'planList':
            require __DIR__.'/planList.php';
            break;
        case 'deviceCheckList':
            require __DIR__.'/deviceList.php';
            break;
        default:
            die(JSON_FORMATTER([
                'status' => 'error',
                'msg' => 'Access denied',
            ]));
    }
} else {
    die(JSON_FORMATTER([
        'status' => 'error',
        'msg' => 'Method not allowed',
    ]));
} 