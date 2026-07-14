
<?php
$conn = new mysqli("localhost", "root", "", "perfume_palace");

if(isset($_POST['query'])){
    $search = $_POST['query'];

    $result = $conn->query("
        SELECT * FROM users 
        WHERE name LIKE '%$search%' 
        OR email LIKE '%$search%' 
        OR city LIKE '%$search%'
        LIMIT 5
    ");

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            echo "<div class='suggest-item'>
                    <b>".$row['name']."</b><br>
                    <small>".$row['email']." | ".$row['city']."</small>
                  </div>";
        }
    } else {
        echo "<div class='suggest-item'>No results found</div>";
    }
}
?>

