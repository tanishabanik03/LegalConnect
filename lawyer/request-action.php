<?php require_once '../db.php';
require_role('lawyer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
    go('lawyer/dashboard.php');
check_csrf();
$id = (int) $_POST['id'];
$action = $_POST['action'] ?? '';
if (!in_array($action, ['Accepted', 'Rejected']))
    go('lawyer/dashboard.php');
$s = $conn->prepare("UPDATE bookings SET status=? WHERE id=? AND lawyer_id=? AND status='Pending'");
$uid = $_SESSION['user_id'];
$s->bind_param('sii', $action, $id, $uid);
$s->execute();
flash($s->affected_rows ? 'Request ' . $action . '.' : 'Request could not be updated.', 'success');
go('lawyer/dashboard.php');
