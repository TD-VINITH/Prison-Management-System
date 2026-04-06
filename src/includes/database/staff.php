<?php
/**
 * Staff (Officer + Warden) DB operations
 */
require_once dirname(__DIR__, 3) . '/src/includes/init.php';
requireRole($auth, ROLE_ADMIN, 'login');

$action = $_POST['action'] ?? '';

switch ($action) {

    // ── ADD OFFICER ──────────────────────────────────────────
    case 'add_officer':
        $f    = trim($_POST['f_name']    ?? '');
        $l    = trim($_POST['l_name']    ?? '');
        $dob  = $_POST['dob']            ?? '';
        $title = trim($_POST['title']    ?? '');
        $dept = trim($_POST['department']?? '');
        $hire = $_POST['hire_date']      ?? '';
        $phone = trim($_POST['phone']    ?? '');
        $email = trim($_POST['email']    ?? '');
        $user  = trim($_POST['username'] ?? '');
        $pass  = $_POST['password']      ?? '';
        $cpass = $_POST['cfmpassword']   ?? '';

        if (!$f || !$l || !$dob || !$title || !$user || !$pass) {
            flash('error', 'Fill all required fields.'); redirect('add-officer'); break;
        }
        if ($pass !== $cpass) {
            flash('error', 'Passwords do not match.'); redirect('add-officer'); break;
        }
        $exists = $pdo->prepare("SELECT 1 FROM Officer WHERE Officer_uname=? LIMIT 1");
        $exists->execute([$user]);
        if ($exists->fetch()) { flash('error', 'Username already exists.'); redirect('add-officer'); break; }

        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "INSERT INTO Officer(Officer_uname,Officer_pwd,First_name,Last_name,Title,Date_of_birth,Email,Hire_date,Department)
             VALUES(?,?,?,?,?,?,?,?,?)"
        );
        $stmt->execute([$user,$hash,$f,$l,$title,$dob,$email,$hire,$dept]);
        $oid = $pdo->lastInsertId();
        if ($phone) {
            $pdo->prepare("INSERT INTO Officer_phone(Officer_phone,Officer_id) VALUES(?,?)")->execute([$phone,$oid]);
        }
        $pdo->commit();
        flash('success', "Officer {$f} {$l} registered (OFF" . str_pad($oid,3,'0',STR_PAD_LEFT) . ").");
        redirect('officers');
        break;

    // ── DELETE OFFICER ────────────────────────────────────────
    case 'delete_officer':
        $id = (int)($_POST['id'] ?? 0);
        if ($id) { $pdo->prepare("DELETE FROM Officer WHERE Officer_id=?")->execute([$id]); }
        flash('success', 'Officer removed.');
        redirect('officers');
        break;

    // ── ADD WARDEN ───────────────────────────────────────────
    case 'add_warden':
        $f    = trim($_POST['f_name']    ?? '');
        $l    = trim($_POST['l_name']    ?? '');
        $dob  = $_POST['dob']            ?? '';
        $hire = $_POST['hire_date']      ?? '';
        $phone = trim($_POST['phone']    ?? '');
        $email = trim($_POST['email']    ?? '');
        $user  = trim($_POST['username'] ?? '');
        $pass  = $_POST['password']      ?? '';
        $cpass = $_POST['cfmpassword']   ?? '';

        if (!$f || !$l || !$user || !$pass) {
            flash('error', 'Fill all required fields.'); redirect('add-warden'); break;
        }
        if ($pass !== $cpass) {
            flash('error', 'Passwords do not match.'); redirect('add-warden'); break;
        }
        $exists = $pdo->prepare("SELECT 1 FROM Warden WHERE Warden_uname=? LIMIT 1");
        $exists->execute([$user]);
        if ($exists->fetch()) { flash('error', 'Username already exists.'); redirect('add-warden'); break; }

        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $pdo->beginTransaction();
        $stmt = $pdo->prepare(
            "INSERT INTO Warden(Warden_uname,Warden_pwd,First_name,Last_name,Email,Date_of_birth,Hire_date)
             VALUES(?,?,?,?,?,?,?)"
        );
        $stmt->execute([$user,$hash,$f,$l,$email,$dob,$hire]);
        $wid = $pdo->lastInsertId();
        if ($phone) {
            $pdo->prepare("INSERT INTO Warden_phone(Warden_phone,Warden_id) VALUES(?,?)")->execute([$phone,$wid]);
        }
        $pdo->commit();
        flash('success', "Warden {$f} {$l} registered (WAR" . str_pad($wid,3,'0',STR_PAD_LEFT) . ").");
        redirect('wardens');
        break;

    // ── DELETE WARDEN (archives to Deleted_wardens) ──────────
    case 'delete_warden':
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $row = $pdo->prepare("SELECT * FROM Warden WHERE Warden_id=?");
            $row->execute([$id]);
            $w = $row->fetch();
            if ($w) {
                $pdo->prepare(
                    "INSERT IGNORE INTO Deleted_wardens(Warden_id,Warden_uname,Warden_pwd,First_name,Last_name,Reason_for_deletion,Deleted_by)
                     VALUES(?,?,?,?,?,?,?)"
                )->execute([$w['Warden_id'],$w['Warden_uname'],$w['Warden_pwd'],$w['First_name'],$w['Last_name'],'Removed by Admin',$auth->getCurrentUser()['username']??'admin']);
                $pdo->prepare("DELETE FROM Warden WHERE Warden_id=?")->execute([$id]);
            }
        }
        flash('success', 'Warden removed and archived.');
        redirect('wardens');
        break;

    default:
        redirect('dashboard');
}
