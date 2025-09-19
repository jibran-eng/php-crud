<?php
require_once 'config.php';
$id = $_GET['id'];

$sql = "SELECT * FROM student WHERE id = $id";

$result = mysqli_query($phpconn, $sql);
$data = mysqli_fetch_assoc($result);

print_r($data);
?>

<form action=""method="post">

<div><input type="text"name="name"placeholder="name"></div><br>
<div><input type="text"name="number"placeholder="Number"></div><br>
<div><input type="text"name="email"placeholder="Email"></div><br>
<div>
        <select name="course" id="">
            <option value="">Select course</option>
            <option value="java">Java</option>
            <option value="php">Php</option>
            <option value="laravel">Laravel</option>
        </select>
    </div><br>
<div>     <input type="submit" value="update student"></div>
</form>

<?php
if($_SERVER['REQUEST_METHOD']=== "POST"){

    $name = $_POST['name'];
    $number = $_POST['number'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    $update = "UPDATE student 
    
    SET name = '$name', number = '$number', course='$course' ,email ='$email'

    WHERE id= $id";

    $result = mysqli_query($phpconn,$update);

    if($result){
       echo "<script> window.location.href='view.php'</script>" ;
    }
    else{
      echo  "mysqli_error($phpconn)";
    }

}

?>