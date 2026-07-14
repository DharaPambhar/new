<?php
session_start();

// Admin check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin'){
    exit("Unauthorized");
}

$conn = new mysqli("localhost", "root", "", "perfume_palace");

if(isset($_POST['action'])){

    // 🔍 SEARCH
    if($_POST['action'] == "search"){

        $search = $conn->real_escape_string($_POST['search']);

        $query = "SELECT * FROM contact_messages 
          WHERE name LIKE '%$search%' 
          OR email LIKE '%$search%' 
          OR message LIKE '%$search%' 
          ORDER BY id DESC";

        $result = $conn->query($query);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){

                $status = $row['status'] ?? 'Unread';
                $unread_class = ($status == 'Unread') ? 'unread' : '';

                echo "
                <tr id='msg_{$row['id']}' class='{$unread_class}'>
                    <td>{$row['id']}</td>
                    <td><b>".htmlspecialchars($row['name'])."</b></td>
                    <td><small style='color:#94a3b8;'>".htmlspecialchars($row['email'])."</small></td>
                    <td>
                        <span id='stat_text_{$row['id']}'>
                            {$status}
                        </span>
                    </td>
                    <td>
                        <button class='btn btn-view' onclick='viewMessage(".json_encode($row).")'>Read</button>
                        <button class='btn btn-delete' onclick='deleteMessage({$row['id']})'>Delete</button>
                    </td>
                </tr>
                ";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center;'>No result found</td></tr>";
        }

        exit();
    }

    // अब id सिर्फ इन actions में use होगा
    if(isset($_POST['id'])){
        $id = (int)$_POST['id'];

        // ✅ Mark as Read
        if($_POST['action'] == 'mark_read') {
            $conn->query("UPDATE contact_messages SET status='Read' WHERE id=$id");
            echo "Success";
        }

        // ✅ Delete
        if($_POST['action'] == 'delete_msg') {
            $conn->query("DELETE FROM contact_messages WHERE id=$id");
            echo "Deleted";
        }
    }
}
?>