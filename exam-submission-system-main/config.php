<?php
// Examination Submission Record System - core config & helpers
session_start();
date_default_timezone_set('Asia/Kuala_Lumpur');

$db = new PDO('sqlite:' . __DIR__ . '/data/exam.sqlite');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

$db->exec("CREATE TABLE IF NOT EXISTS users(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE NOT NULL,
  password_hash TEXT NOT NULL,
  full_name TEXT NOT NULL,
  role TEXT NOT NULL CHECK(role IN ('student','admin')))");
$db->exec("CREATE TABLE IF NOT EXISTS submissions(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  student_id INTEGER NOT NULL,
  subject_code TEXT NOT NULL,
  assessment_title TEXT NOT NULL,
  submission_date TEXT NOT NULL,
  submission_ref TEXT UNIQUE NOT NULL,
  status TEXT NOT NULL DEFAULT 'Pending' CHECK(status IN ('Pending','Accepted','Rejected')),
  reviewed_by INTEGER, reviewed_at TEXT,
  created_at TEXT NOT NULL,
  FOREIGN KEY(student_id) REFERENCES users(id))");
$db->exec("CREATE TABLE IF NOT EXISTS audit_log(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER, action TEXT, submission_id INTEGER, detail TEXT, created_at TEXT)");

// Seed demo accounts on first run
if ($db->query("SELECT COUNT(*) c FROM users")->fetch()['c'] == 0) {
    $ins = $db->prepare("INSERT INTO users(username,password_hash,full_name,role) VALUES(?,?,?,?)");
    $ins->execute(['admin',    password_hash('admin123',   PASSWORD_DEFAULT), 'Exam Administrator', 'admin']);
    $ins->execute(['student1', password_hash('student123', PASSWORD_DEFAULT), 'Aina Student',        'student']);
    $ins->execute(['student2', password_hash('student123', PASSWORD_DEFAULT), 'Daniel Student',      'student']);
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }
function flash($msg, $type = 'ok') { $_SESSION['flash'] = [$msg, $type]; }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' ||
        !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400); exit('Invalid request (CSRF check failed).');
    }
}

// Risk: unauthorised access -> every protected page calls this
function require_login($role = null) {
    if (empty($_SESSION['user'])) redirect('index.php');
    if ($role && $_SESSION['user']['role'] !== $role) {
        http_response_code(403); exit('403 Forbidden: you are not authorised to do this.');
    }
    return $_SESSION['user'];
}

function audit($db, $action, $subId, $detail = '') {
    $db->prepare("INSERT INTO audit_log(user_id,action,submission_id,detail,created_at) VALUES(?,?,?,?,?)")
       ->execute([$_SESSION['user']['id'] ?? null, $action, $subId, $detail, date('Y-m-d H:i:s')]);
}

// Risk: inadequate validation (errors are keyed by field so the form can show them next to the input)
function validate_submission(PDO $db, array $in, ?int $ignoreId = null): array {
    $errors = [];
    $d = [
        'subject_code'     => strtoupper(trim($in['subject_code'] ?? '')),
        'assessment_title' => trim($in['assessment_title'] ?? ''),
        'submission_date'  => trim($in['submission_date'] ?? ''),
        'submission_ref'   => trim($in['submission_ref'] ?? ''),
    ];
    if (!preg_match('/^[A-Z]{2,4}[0-9]{3,4}$/', $d['subject_code']))
        $errors['subject_code'] = 'Use 2-4 letters followed by 3-4 digits, for example CSC301.';
    if (mb_strlen($d['assessment_title']) < 3 || mb_strlen($d['assessment_title']) > 150)
        $errors['assessment_title'] = 'Enter a title between 3 and 150 characters.';
    $dt = DateTime::createFromFormat('Y-m-d', $d['submission_date']);
    if (!$dt || $dt->format('Y-m-d') !== $d['submission_date'])
        $errors['submission_date'] = 'Choose a valid date.';
    if (!preg_match('/^[A-Za-z0-9\-]{4,30}$/', $d['submission_ref']))
        $errors['submission_ref'] = 'Use 4-30 letters, digits or hyphens, for example SUB-2026-001.';
    else {
        $q = $db->prepare("SELECT id FROM submissions WHERE submission_ref=? AND id<>?");
        $q->execute([$d['submission_ref'], $ignoreId ?? 0]);
        if ($q->fetch()) $errors['submission_ref'] = 'This reference is already used. Enter a different one.';
    }
    return [$d, $errors];
}

// Risk: incorrect status changes -> only Pending records may be edited/deleted/reviewed
function get_own_pending(PDO $db, int $id, int $studentId) {
    $q = $db->prepare("SELECT * FROM submissions WHERE id=? AND student_id=?");
    $q->execute([$id, $studentId]);
    $r = $q->fetch();
    if (!$r) { http_response_code(404); exit('Record not found.'); }
    if ($r['status'] !== 'Pending') {
        flash('This record has already been decided, so it can no longer be changed.', 'err'); redirect('dashboard.php');
    }
    return $r;
}
