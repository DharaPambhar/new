<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$limit = 3;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$search = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : '';
$offset = ($page - 1) * $limit;

// સર્ચ કન્ડિશન
$where = "";
if ($search != "") {
    $where = " WHERE id LIKE '%$search%' OR product_name LIKE '%$search%' OR status LIKE '%$search%' OR user_id LIKE '%$search%' ";
}

// ડેટા ક્વેરી
$sql = "SELECT * FROM orders $where ORDER BY id ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// કુલ રેકોર્ડ્સ (પેજીનેશન માટે)
$count_sql = "SELECT COUNT(*) as total FROM orders $where";
$total_records = $conn->query($count_sql)->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

$table_data = "";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $status_cls = strtolower($row['status']);
        $encoded_row = json_encode($row);
        $amount = number_format($row['amount'], 2);
        
        $table_data .= "<tr>
            <td>#{$row['id']}</td>
            <td><b>User-{$row['user_id']}</b></td>
            <td>" . htmlspecialchars($row['product_name']) . "</td>
            <td>{$row['quantity']}</td>
            <td>$ {$amount}</td>
            <td>
                <button class='status $status_cls' onclick='changeStatus({$row['id']}, \"{$row['status']}\")'>
                    {$row['status']}
                </button>
            </td>
            <td>
                <button class='btn btn-view' onclick='viewData($encoded_row)'>View</button>
                <button class='btn btn-edit' onclick='editData($encoded_row)'>Edit</button>
                <button class='btn btn-delete' onclick='deleteOrder({$row['id']})'>Delete</button>
            </td>
        </tr>";
    }
} else {
    $table_data = "<tr><td colspan='7' style='padding:30px; color:#94a3b8;'>No orders found matching your search.</td></tr>";
}

// પેજીનેશન UI
$pagination_html = "";
if ($total_pages > 1) {
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i == $page) ? "active-pg" : "";
        $pagination_html .= "<button class='pg-btn $active' onclick='loadData($i)'>$i</button>";
    }
}

echo json_encode(['table' => $table_data, 'pagination' => $pagination_html]);
?>