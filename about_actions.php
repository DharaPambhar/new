<?php
$conn = new mysqli("localhost","root","","perfume_palace");

$search = $_POST['search'];

$q = $conn->query("SELECT * FROM about_content 
WHERE section_title LIKE '%$search%' 
OR section_text LIKE '%$search%'");

if($q->num_rows){
    while($r=$q->fetch_assoc()){
        echo "<tr>
        <td>{$r['section_title']}</td>
        <td>".substr($r['section_text'],0,60)."...</td>
        <td>
        <button onclick='viewData(".json_encode($r).")'>View</button>
        <a href='?edit={$r['id']}'>Edit</a>
        <a href='?delete={$r['id']}'>Delete</a>
        </td>
        </tr>";
    }
}else{
    echo "<tr><td colspan='3'>No result</td></tr>";
}