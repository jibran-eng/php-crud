<?php
    require_once "config.php";

    $sql = "SELECT * FROM student";
    $result = mysqli_query($phpconn, $sql);

?>

<h2>All students records</h2>
<a href="add.php">Add new student</a>
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Username</th>
            <th>Number</th>
            <th>Course</th>
            <th>Delete</th>
            <th>Update</th>
            <th>Email</th>
        </tr>
    </thead>

    <tbody>
        <?php
            if(mysqli_num_rows($result) > 0){
                foreach ($result as $row) {
                echo "<tr>";
                    echo "<td>".$row['id']."</td>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['number']."</td>";
                    echo "<td>".$row['course']."</td>";
                    
                    echo "<td> <a href='./data.php?id=" . $row['id'] . "'>Delete</a></td>";
                    echo "<td> <a href='./update.php?id=" . $row['id'] . "'>Update</a></td>";
                    
                    echo "<td>".$row['email']."</td>";

                    
                  
                echo "</tr>";
      
                }
            }else{
                echo "No recored available";
            }
            
        ?>
    </tbody>
</table>