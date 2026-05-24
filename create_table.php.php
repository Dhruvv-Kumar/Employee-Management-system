<html>
<head>
<title>Creating Table employee</title>
</head>
<body>
<?php
$con=mysqli_connect("localhost","root","","Dhruv");
if(mysqli_connect_errno())
{
echo "Failed to connect ",mysqli_connect_errno();
}
else
{
echo "Database Connected <br>";
}

$sql="CREATE TABLE employees(Name VARCHAR(50),Email VARCHAR(50),Phone VARCHAR(20),Gender VARCHAR(10),DOB DATE,Address TEXT,Department VARCHAR(50),Designation VARCHAR(50),Nationality VARCHAR(50),DOJ Date,Salary DECIMAL(10,2))";

if(mysqli_query($con,$sql))
{
echo "<br> Table Created Successfully!!";
}
else
{
echo "<br> Table Not Created!!".mysqli_error($con);
}
mysqli_close($con);
?>
</body>
</html>