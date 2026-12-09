<?php
require 'config.php';
$u = require_login('admin');
csrf_check();
$id = (int)($_POST['id'] ?? 0);
$decision = $_POST['decision'] ?? '';
if (!in_array($decision, ['Accepted','Rejected'], true)) { http_response_code(400); exit('Invalid decision.'); }
// Status can only move Pending -> Accepted/Rejected (never back)
$st = $db->prepare("UPDATE submissions SET status=?, reviewed_by=?, reviewed_at=? WHERE id=? AND status='Pending'");
$st->execute([$decision, $u['id'], date('Y-m-d H:i:s'), $id]);
if ($st->rowCount()) { audit($db, strtoupper($decision), $id); flash("Record " . strtolower($decision) . "."); }
else flash('Record is not Pending or does not exist.', 'err');
redirect('dashboard.php');
