<?php
/**
 * Prisoner DB operations
 * All actions routed through POST to ?page=prisoner-action
 */
require_once dirname(__DIR__, 3) . '/src/includes/init.php';

if (!$auth->isLoggedIn()) { redirect('login'); }

$action = $_POST['action'] ?? '';

switch ($action) {

    // ── ADD PRISONER (officer) ──────────────────────────────
    case 'add':
        requireRole($auth, ROLE_OFFICER, 'login');
        $f    = trim($_POST['f_name']   ?? '');
        $l    = trim($_POST['l_name']   ?? '');
        $din  = $_POST['date_in']       ?? '';
        $dout = $_POST['date_out']      ?? '';
        $dob  = $_POST['dob']           ?? '';
        $h    = (int)($_POST['height']  ?? 0);
        $w    = (int)($_POST['weight']  ?? 0);
        $addr = trim($_POST['address']  ?? '');
        $sec  = (int)($_POST['section_id'] ?? 0);
        $cat  = $_POST['crime_category']   ?? 'Non-Violent';
        $risk = $_POST['risk_level']       ?? 'Medium';
        $med  = trim($_POST['medical']     ?? 'None');
        $emg  = trim($_POST['emergency']   ?? '');
        $ipc  = (int)($_POST['ipc']        ?? 0);

        if (!$f || !$l || !$din || !$dob || !$h || !$addr || !$sec) {
            flash('error', 'Please fill all required fields.');
            redirect('add-prisoner'); break;
        }
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare(
                "INSERT INTO Prisoner(First_name,Last_name,Date_in,Dob,Height,Weight,Date_out,Address,
                 Section_id,Status_inout,Crime_category,Risk_level,Medical_conditions,Emergency_contact)
                 VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
            );
            $stmt->execute([$f,$l,$din,$dob,$h,$w,$dout ?: null,$addr,$sec,'in',$cat,$risk,$med,$emg]);
            $pid = $pdo->lastInsertId();

            if ($ipc) {
                $pdo->prepare("INSERT INTO Commits(IPC,Prisoner_id,Conviction_date) VALUES(?,?,?)")
                    ->execute([$ipc, $pid, $din]);
            }
            $pdo->commit();
            flash('success', "Prisoner #{$pid} registered successfully.");
            redirect('prisoners');
        } catch (PDOException $e) {
            $pdo->rollBack();
            error_log("Add prisoner: " . $e->getMessage());
            flash('error', 'Database error. Please try again.');
            redirect('add-prisoner');
        }
        break;

    // ── UPDATE STATUS (officer) ─────────────────────────────
    case 'update_status':
        requireRole($auth, ROLE_OFFICER, 'login');
        $pid    = (int)($_POST['prisoner_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        if (!$pid || !$status) { flash('error', 'Invalid input.'); redirect('prisoner-status'); break; }
        $pdo->prepare("UPDATE Prisoner SET Status_inout=? WHERE Prisoner_id=?")->execute([$status, $pid]);
        flash('success', "Prisoner #{$pid} status updated to " . strtoupper($status));
        redirect('prisoner-status');
        break;

    // ── UPDATE DATE OUT (officer) ───────────────────────────
    case 'update_dateout':
        requireRole($auth, ROLE_OFFICER, 'login');
        $pid  = (int)($_POST['prisoner_id'] ?? 0);
        $date = $_POST['date_out'] ?? '';
        if (!$pid || !$date) { flash('error', 'Select prisoner and date.'); redirect('prisoner-dateout'); break; }
        $pdo->prepare("UPDATE Prisoner SET Date_out=? WHERE Prisoner_id=?")->execute([$date, $pid]);
        flash('success', "Release date updated for Prisoner #{$pid}.");
        redirect('prisoner-dateout');
        break;

    // ── TRANSFER SECTION (warden) ───────────────────────────
    case 'transfer_section':
        requireRole($auth, ROLE_WARDEN, 'login');
        $pid = (int)($_POST['prisoner_id'] ?? 0);
        $sid = (int)($_POST['section_id']  ?? 0);
        if (!$pid || !$sid) { flash('error', 'Select prisoner and section.'); redirect('prisoner-section'); break; }

        $sec = $pdo->prepare("SELECT Capacity, Current_population FROM Section WHERE Section_id=?");
        $sec->execute([$sid]);
        $s = $sec->fetch();
        if (!$s) { flash('error', 'Section not found.'); redirect('prisoner-section'); break; }
        if ($s['Current_population'] >= $s['Capacity']) {
            flash('error', 'Target section is at full capacity.');
            redirect('prisoner-section'); break;
        }
        $pdo->prepare("UPDATE Prisoner SET Section_id=? WHERE Prisoner_id=?")->execute([$sid, $pid]);
        flash('success', "Prisoner #{$pid} transferred to Section {$sid}.");
        redirect('prisoner-section');
        break;

    // ── ADD IPC TO PRISONER (officer) ───────────────────────
    case 'add_ipc':
        requireRole($auth, ROLE_OFFICER, 'login');
        $pid      = (int)($_POST['prisoner_id']  ?? 0);
        $ipc      = (int)($_POST['ipc']          ?? 0);
        $cdate    = $_POST['conviction_date']    ?? date('Y-m-d');
        $sentence = (int)($_POST['sentence']     ?? 0);
        $fine     = (float)($_POST['fine']       ?? 0);
        if (!$pid || !$ipc) { flash('error', 'Select prisoner and IPC section.'); redirect('ipc-update'); break; }
        try {
            $pdo->prepare("INSERT INTO Commits(IPC,Prisoner_id,Conviction_date,Sentence_length_months,Fine_amount)
                           VALUES(?,?,?,?,?)")->execute([$ipc,$pid,$cdate,$sentence,$fine]);
            flash('success', "IPC §{$ipc} added to Prisoner #{$pid}.");
        } catch (PDOException $e) {
            flash('error', 'IPC already assigned or database error.');
        }
        redirect('ipc-update');
        break;

    default:
        redirect('dashboard');
}
