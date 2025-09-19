<?php
require_once "config.php";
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
<div>     <input type="submit" value="click to add student"></div>
</form>

<?php
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];
    $number=$_POST['number'];
    $course=$_POST['course'];
    $email=$_POST['email'];

    $sql = "INSERT INTO student(name, number, course,email) 
                VALUES ('$name', '$number', '$course','$email')";
    
        $result = mysqli_query($phpconn, $sql);

        if($result){
            // echo "Added to database";
            echo "<script>window.location.href = 'view.php'</script>";
        }else{
            echo mysqli_error($phpconn);
        }
}
?>

