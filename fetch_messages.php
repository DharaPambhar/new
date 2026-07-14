<?php
session_start();
$conn = new mysqli("localhost", "root", "", "perfume_palace");

$limit = 10;
$page = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$search = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : '';
$offset = ($page - 1) * $limit;

// સર્ચ ફિલ્ટર
$where = "";
if ($search != "") {
    $where = " WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR subject LIKE '%$search%' ";
}

// ડેટા મેળવવો
$sql = "SELECT * FROM contact_messages $where ORDER BY id DESC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// કુલ પેજ ગણવા માટે
$count_res = $conn->query("SELECT COUNT(*) AS total FROM contact_messages $where");
$total_data = $count_res->fetch_assoc();
$total_pages = ceil($total_data['total'] / $limit);

$table_data = "";
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $m_status = $row['status'] ?? 'Unread';
        $unread_class = ($m_status == 'Unread') ? 'unread' : '';
        $row_json = json_encode($row);
        
        $table_data .= "
        <tr id='msg_{$row['id']}' class='$unread_class'>
            <td>{$row['id']}</td>
            <td><b>" . htmlspecialchars($row['name']) . "</b></td>
            <td>" . htmlspecialchars($row['email']) . "</td>
            <td>" . htmlspecialchars($row['subject']) . "</td>
            <td><span id='stat_text_{$row['id']}'>$m_status</span></td>
            <td>
                <button class='btn btn-view' onclick='viewMessage($row_json)'>Read</button>
                <button class='btn btn-delete' onclick='deleteMessage({$row['id']})'>Delete</button>
            </td>
        </tr>";
    }
} else {
    $table_data = "<tr><td colspan='6' style='text-align:center;'>No messages found.</td></tr>";
}

$pagination_html = "";
for ($i = 1; $i <= $total_pages; $i++) {
    $active = ($i == $page) ? "active-pg" : "";
    $pagination_html .= "<button class='pg-btn $active' onclick='loadMessages($i)'>$i</button>";
}

echo json_encode(['table' => $table_data, 'pagination' => $pagination_html]);
?>