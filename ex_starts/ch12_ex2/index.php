<?php
// Bước 2: Bắt đầu session và đặt thời gian sống 1 năm
$lifetime = 60 * 60 * 24 * 365; // 1 năm
session_set_cookie_params($lifetime, '/');
session_start();

// Lấy action
$action = filter_input(INPUT_POST, 'action');
if ($action === NULL) {
    $action = filter_input(INPUT_GET, 'action');
    if ($action === NULL) {
        $action = 'list_tasks';
    }
}

// Nếu chưa có session task_list thì tạo mảng rỗng
if (!isset($_SESSION['task_list'])) {
    $_SESSION['task_list'] = array();
}

switch ($action) {
    case 'add':
        $new_task = filter_input(INPUT_POST, 'newtask');
        if (!empty($new_task)) {
            $_SESSION['task_list'][] = $new_task;
        }
        include('task_list.php');
        break;

    case 'delete':
        $task_index = filter_input(INPUT_POST, 'taskid', FILTER_VALIDATE_INT);
        if ($task_index !== NULL && $task_index !== false) {
            unset($_SESSION['task_list'][$task_index]);
            $_SESSION['task_list'] = array_values($_SESSION['task_list']); // sắp xếp lại index
        }
        include('task_list.php');
        break;

    case 'list_tasks':
    default:
        include('task_list.php');
        break;
}
