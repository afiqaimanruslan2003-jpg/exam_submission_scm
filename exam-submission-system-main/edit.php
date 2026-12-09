<?php
require 'config.php';
$u = require_login('student');
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$rec = get_own_pending($db, $id, $u['id']);
$errors = []; $d = $rec;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    [$d, $errors] = validate_submission($db, $_POST, $id);
    if (!$errors) {
        $db->prepare("UPDATE submissions SET subject_code=?,assessment_title=?,submission_date=?,submission_ref=?
                      WHERE id=? AND student_id=? AND status='Pending'")
           ->execute([$d['subject_code'],$d['assessment_title'],$d['submission_date'],$d['submission_ref'],$id,$u['id']]);
        audit($db, 'UPDATE', $id, $d['submission_ref']);
        flash('Changes saved.'); redirect('dashboard.php');
    }
}
$title = 'Update submission'; $action = 'Update'; $page = 'edit'; include 'header.php';
?>
<?php include 'form_partial.php'; ?>
<?php include 'footer.php'; ?>
