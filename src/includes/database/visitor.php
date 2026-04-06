<?php
/**
 * Visitor & Visit DB operations
 */
require_once dirname(__DIR__, 3) . '/src/includes/init.php';
requireRole($auth, ROLE_OFFICER, 'login');

$action = $_POST['action'] ?? '';

if ($action === 'add_visit') {
    $f       = trim($_POST['f_name']     ?? '');
    $l       = trim($_POST['l_name']     ?? '');
    $aadhaar = trim($_POST['aadhaar']    ?? '');
    $phone   = trim($_POST['phone']      ?? '');
    $email   = trim($_POST['email']      ?? '');
    $rel     = trim($_POST['relation']   ?? '');
    $addr    = trim($_POST['address']    ?? '');
    $date    = $_POST['date_visit']      ?? '';
    $slot    = $_POST['time_slot']       ?? '';
    $pid     = (int)($_POST['prisoner_id'] ?? 0);

    if (!$f || !$l || !$aadhaar || !$date || !$slot || !$pid) {
        flash('error', 'Fill all required fields.');
        redirect('add-visitor'); return;
    }
    if (strlen($aadhaar) !== 12 || !ctype_digit($aadhaar)) {
        flash('error', 'Aadhaar must be exactly 12 digits.');
        redirect('add-visitor'); return;
    }

    try {
        $pdo->beginTransaction();

        // Upsert visitor
        $exists = $pdo->prepare("SELECT 1 FROM Visitor WHERE Aadhaar=? LIMIT 1");
        $exists->execute([$aadhaar]);
        if (!$exists->fetch()) {
            $pdo->prepare(
                "INSERT INTO Visitor(Aadhaar,First_name,Last_name,Phone,Email,Relationship_with_prisoner,Address)
                 VALUES(?,?,?,?,?,?,?)"
            )->execute([$aadhaar,$f,$l,$phone,$email,$rel,$addr]);
        }

        // Insert visit
        $pdo->prepare(
            "INSERT INTO Visit(Visitor_aadhaar,Date_visit,Time_slot,Prisoner_id,Status)
             VALUES(?,?,?,?,?)"
        )->execute([$aadhaar,$date,$slot,$pid,VISIT_SCHEDULED]);

        $pdo->commit();
        flash('success', "Visit scheduled for {$f} {$l} on {$date} at {$slot}.");
        redirect('visitors');
    } catch (PDOException $e) {
        $pdo->rollBack();
        flash('error', 'Duplicate visit slot or database error: ' . $e->getMessage());
        redirect('add-visitor');
    }
} elseif ($action === 'update_visit_status') {
    requireRole($auth, ROLE_OFFICER, 'login');
    $vid    = (int)($_POST['visit_id'] ?? 0);
    $status = $_POST['status'] ?? '';
    if ($vid && $status) {
        $pdo->prepare("UPDATE Visit SET Status=? WHERE Visit_id=?")->execute([$status, $vid]);
        flash('success', "Visit #{$vid} marked as {$status}.");
    }
    redirect('visitors');
} else {
    redirect('dashboard');
}
