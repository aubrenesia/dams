<?php
session_start();
include_once 'db.php';
include_once 'layout.php';

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES); }
function flash($message) { $_SESSION['flash'][] = $message; }
function redirect($url) { header("Location: " . $url); exit; }
function fmt_date($ts) { return date('m-d-Y', strtotime($ts)); }
function order_no($id) { return str_pad((string)$id, 4, "0", STR_PAD_LEFT); }

// role log in destination
function home_for($role) { return $role === 'Relief Worker' ? 'worker_dashboard.php' : 'dashboard.php'; }

function require_login($role) {
    if (!isset($_SESSION['user_id'])) {
        flash("Please log in first.");
        redirect($role === 'Relief Worker' ? "worker_login.php" : "login.php");
    }
    if ($_SESSION['role'] !== $role) {
        flash("That page is for the " . $role . " role.");
        redirect(home_for($_SESSION['role']));
    }
}

function current_user($conn) {
    $r = db_query($conn, "SELECT * FROM user WHERE user_id = ?", "i", [$_SESSION['user_id']]);
    return $r[0] ?? null;
}

// items on one order
function order_lines($conn, $order_id) {
    return db_query($conn,
        "SELECT i.item_id, i.item_name, i.item_count, oi.quantity
         FROM order_item oi JOIN inventory i ON i.item_id = oi.item_id
         WHERE oi.order_id = ? ORDER BY i.item_name", "i", [$order_id]);
}

// disaster victim: creating an order 
function create_order($conn, $user_id, $shelter_id, $address, $lines) {
    $address = trim($address);
    if ($address === "") return [null, "Enter a shipping address."];
    if (count($lines) === 0) return [null, "Add at least one item to your order."];
    if (count(db_query($conn, "SELECT shelter_id FROM shelter WHERE shelter_id = ?", "i", [$shelter_id])) === 0)
        return [null, "Please select a shelter."];
    foreach ($lines as [$item_id, $q]) {
        $r = db_query($conn, "SELECT item_name, item_count FROM inventory WHERE item_id = ? AND shelter_id = ?",
                      "ii", [$item_id, $shelter_id]);
        if (count($r) === 0) return [null, "That item is not available at the selected shelter."];
        if ($q < 1 || $q > $r[0]['item_count'])
            return [null, "Only " . $r[0]['item_count'] . " x " . $r[0]['item_name'] . " available."];
    }
    $conn->begin_transaction();
    try {
        $o = db_exec($conn, "INSERT INTO order_request (user_id, shelter_id, order_address) VALUES (?, ?, ?)",
                     "iis", [$user_id, $shelter_id, $address]);
        foreach ($lines as [$item_id, $q]) {
            db_exec($conn, "INSERT INTO order_item (order_id, item_id, quantity) VALUES (?, ?, ?)",
                    "iii", [$o['id'], $item_id, $q]);
        }
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
    return [$o['id'], null];
}

// shleter items
function inventory_map($conn) {
    $map = [];
    foreach (db_query($conn, "SELECT item_id, item_name, item_count, shelter_id FROM inventory ORDER BY item_name") as $r) {
        $map[$r['shelter_id']][] = ["id" => (int)$r['item_id'], "name" => $r['item_name'], "count" => (int)$r['item_count']];
    }
    return $map;
}

// relief worker 
function managed_shelters($conn) {
    return db_query($conn, "SELECT shelter_id, shelter_name, shelter_address FROM shelter WHERE user_id = ? ORDER BY shelter_name",
                    "i", [$_SESSION['user_id']]);
}

function current_shelter($conn) {
    $list = managed_shelters($conn);
    if (count($list) === 0) return null;
    foreach ($list as $s) {
        if (isset($_SESSION['shelter_id']) && (int)$s['shelter_id'] === (int)$_SESSION['shelter_id']) return $s;
    }
    $_SESSION['shelter_id'] = (int)$list[0]['shelter_id'];
    return $list[0];
}

// approve/deny pending order
function decide_order($conn, $order_id, $action, $shelter_id) {
    $conn->begin_transaction();
    try {
        $ok = db_query($conn,
            "SELECT o.order_id FROM order_request o JOIN shelter s ON s.shelter_id = o.shelter_id
             WHERE o.order_id = ? AND s.shelter_id = ? AND s.user_id = ? AND o.order_status = 'Pending'",
            "iii", [$order_id, $shelter_id, $_SESSION['user_id']]);
        if (count($ok) === 0) {
            $conn->rollback();
            return [false, "Order #" . order_no($order_id) . " is not pending at your shelter."];
        }
        if ($action === "approve") {
            $lines = db_query($conn,
                "SELECT oi.item_id, oi.quantity, i.item_name, i.item_count
                 FROM order_item oi JOIN inventory i ON i.item_id = oi.item_id
                 WHERE oi.order_id = ? FOR UPDATE", "i", [$order_id]);
            $short = [];
            foreach ($lines as $l) {
                if ($l['quantity'] > $l['item_count']) $short[] = $l['item_name'];
            }
            if (count($short) > 0) {
                $conn->rollback();
                return [false, "Order #" . order_no($order_id) . ": not enough stock of " . implode(", ", $short) . "."];
            }
            foreach ($lines as $l) {
                db_exec($conn, "UPDATE inventory SET item_count = item_count - ? WHERE item_id = ?",
                        "ii", [$l['quantity'], $l['item_id']]);
            }
            $new = "Approved";
        } else {
            $new = "Denied";
        }
        db_exec($conn, "UPDATE order_request SET order_status = ? WHERE order_id = ?", "si", [$new, $order_id]);
        $conn->commit();
        return [true, "Order #" . order_no($order_id) . " " . strtolower($new) . "."];
    } catch (Exception $e) {
        $conn->rollback();
        throw $e;
    }
}

// pending orders
function pending_orders($conn, $shelter_id) {
    $orders = db_query($conn,
        "SELECT o.order_id, o.order_date, u.first_name, u.last_name
         FROM order_request o JOIN user u ON u.user_id = o.user_id
         WHERE o.shelter_id = ? AND o.order_status = 'Pending' ORDER BY o.order_date, o.order_id", "i", [$shelter_id]);
    foreach ($orders as &$o) { $o['lines'] = order_lines($conn, $o['order_id']); }
    return $orders;
}

function render_incoming($orders, $show_date, $return) {
    if (count($orders) === 0) { echo '<p class="empty">No pending orders right now.</p>'; return; }
    echo '<table class="grid"><tr><th>Order #</th><th>Item</th><th>Qty</th><th>Stock Qty</th><th>Order Name</th>';
    if ($show_date) echo '<th>Date</th>';
    echo '<th>Approve?</th></tr>';
    foreach ($orders as $o) {
        $n = max(1, count($o['lines']));
        foreach ($o['lines'] as $k => $l) {
            echo '<tr>';
            if ($k === 0) echo '<td rowspan="' . $n . '">' . order_no($o['order_id']) . '</td>';
            $low = $l['quantity'] > $l['item_count'] ? ' class="low"' : '';
            echo '<td>' . h($l['item_name']) . '</td><td>' . (int)$l['quantity'] . '</td><td' . $low . '>' . (int)$l['item_count'] . '</td>';
            if ($k === 0) {
                echo '<td rowspan="' . $n . '">' . h($o['last_name'] . ', ' . substr($o['first_name'], 0, 1) . '.') . '</td>';
                if ($show_date) echo '<td rowspan="' . $n . '">' . fmt_date($o['order_date']) . '</td>';
                echo '<td rowspan="' . $n . '"><form method="POST" action="decide.php" class="inline">'
                   . '<input type="hidden" name="order_id" value="' . (int)$o['order_id'] . '">'
                   . '<input type="hidden" name="return" value="' . h($return) . '">'
                   . '<button class="pill small ok" name="action" value="approve">Approve</button> '
                   . '<button class="pill small no" name="action" value="deny">Deny</button></form></td>';
            }
            echo '</tr>';
        }
    }
    echo '</table>';
}
?>
