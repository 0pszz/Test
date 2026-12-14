<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/db.php';

function respond(array $data, int $status = 200): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $pdo = db();
    $action = $_GET['action'] ?? '';
    if ($action === 'list') {
        $rows = $pdo->query('SELECT * FROM bookings ORDER BY date DESC, start ASC')->fetchAll();
        respond(['ok' => true, 'bookings' => $rows]);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(['ok'=>false,'error'=>'طريقة الطلب غير مسموحة'], 405);
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) respond(['ok'=>false,'error'=>'البيانات المرسلة غير صحيحة'], 400);

    if ($action === 'add') {
        $name = trim((string)($input['name'] ?? ''));
        $phone = trim((string)($input['phone'] ?? ''));
        $date = (string)($input['date'] ?? '');
        $start = (string)($input['start'] ?? '');
        $end = (string)($input['end'] ?? '');
        $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_INT);
        $paid = filter_var($input['paid'] ?? 0, FILTER_VALIDATE_INT);
        $status = (string)($input['status'] ?? 'confirmed');
        $notes = trim((string)($input['notes'] ?? ''));

        if ($name === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
            !preg_match('/^\d{2}:\d{2}$/', $start) || !preg_match('/^\d{2}:\d{2}$/', $end) ||
            $end <= $start || $price === false || $paid === false || $price < 0 || $paid < 0 || $paid > $price) {
            respond(['ok'=>false,'error'=>'تأكد من معلومات الحجز والمبالغ والأوقات'], 422);
        }
        if (!in_array($status, ['confirmed','pending'], true)) $status = 'confirmed';

        $check = $pdo->prepare("SELECT COUNT(*) FROM bookings
            WHERE date = :date AND status != 'cancelled'
            AND start < :end AND end > :start");
        $check->execute([':date'=>$date, ':start'=>$start, ':end'=>$end]);
        if ((int)$check->fetchColumn() > 0) respond(['ok'=>false,'error'=>'هذا الوقت متداخل مع حجز آخر!'], 409);

        $stmt = $pdo->prepare('INSERT INTO bookings (name,phone,date,start,end,price,paid,status,notes)
            VALUES (:name,:phone,:date,:start,:end,:price,:paid,:status,:notes)');
        $stmt->execute(compact('name','phone','date','start','end','price','paid','status','notes'));
        respond(['ok'=>true,'id'=>(int)$pdo->lastInsertId()]);
    }

    if ($action === 'delete') {
        $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id || $id < 1) respond(['ok'=>false,'error'=>'رقم الحجز غير صحيح'], 422);
        $stmt = $pdo->prepare('DELETE FROM bookings WHERE id = ?');
        $stmt->execute([$id]);
        respond(['ok'=>true]);
    }

    respond(['ok'=>false,'error'=>'الطلب غير معروف'], 404);
} catch (Throwable $e) {
    respond(['ok'=>false,'error'=>'تعذر تنفيذ العملية. تحقق من تفعيل PHP SQLite.'], 500);
}
