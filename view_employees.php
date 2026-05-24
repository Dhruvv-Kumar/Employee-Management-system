<?php
$con=mysqli_connect("localhost","root","","Dhruv");
if(mysqli_connect_errno())
{
echo "Failed to connect ",mysqli_connect_errno();
}
$query = "SELECT * FROM employees"; 
$result=mysqli_query($con,$query);
?>

<html>
<head>
<title>View Employees</title>
<style>

body 
{
background-color: lightblue; 
}
    
h1 
{ 
text-align: center; 
margin-top: 30px; 
color: darkblue
}

table 
{
margin: 50px auto;
border-collapse: collapse;
}

th 
{
background-color: darkblue;
color: white;
padding: 12px;
}

td 
{
background-color: white;
padding: 10px;
text-align: center;
border: 1px solid black;
}

</style>
</head>

<body>
<h1>Employee List</h1>
<table>
<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>DOB</th>
<th>Address</th>
<th>Department</th>
<th>Designation</th>
<th>Nationality</th>
<th>Date of Joining</th>
<th>Salary</th>
</tr>

<?php
while($row = mysqli_fetch_array($result)) 
{
echo "<tr>
<td>".$row['Name']."</td>
<td>".$row['Email']."</td>
<td>".$row['Phone']."</td>
<td>".$row['Gender']."</td>
<td>".$row['DOB']."</td>
<td>".$row['Address']."</td>
<td>".$row['Department']."</td>
<td>".$row['Designation']."</td>
<td>".$row['Nationality']."</td>
<td>".$row['DOJ']."</td>
<td>".$row['Salary']."</td>
</tr>";
}

mysqli_close($con);
?>
</table>
</body>
</html>