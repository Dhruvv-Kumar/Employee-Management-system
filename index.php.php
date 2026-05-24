<html>
<head>
<title>Employee Details</title>
<style>

body 
{
background-image: url("office-6755544.png");
background-size: cover;
color: white;
font-family: Arial;
}

h1 
{
text-align: center;
margin-top: 30px;
}

table 
{
margin: 50px auto;
background: rgba(0, 0, 0, 0.6);
padding: 20px;
border-radius: 10px;
}

td 
{
padding: 10px;
}

input, textarea, select 
{
width: 250px;
padding: 6px;
border-radius: 5px;
}

input[type="submit"], input[type="reset"] 
{
width: 100px;
background-color: green;
color: white;
font-weight: bold;
}

input[type="reset"] 
{
background-color: red;
}

</style>
</head>
<body>

<h1>Add Employee Record</h1>

<form action="ems.php" method="post">

<table>
<tr><td>Full Name </td> <td><input type="text" name="name" required></td></tr>

<tr><td>Email</td> <td><input type="email" name="email" required></td></tr>

<tr><td>Phone</td> <td><input type="text" name="phone" required></td></tr>

<tr><td>Gender: </td>
<td>
<input type="radio" name="gender" value="Male" required> Male
<input type="radio" name="gender" value="Female" required> Female
<input type="radio" name="gender" value="Other" required> Other
</td>
</tr>

<tr><td>Date of Birth </td> <td><input type="date" name="dob" required></td></tr>

<tr><td>Address </td><td><textarea name="address" rows="2" required></textarea></td></tr>

<tr><td>Department </td> <td><input type="text" name="department" required></td></tr>

<tr><td>Designation </td> <td><input type="text" name="designation" required></td></tr>

<tr><td>Nationality </td> <td><input type="text" name="nationality" required></td></tr>

<tr><td>Date of Joining </td> <td><input type="date" name="doj" required></td></tr>

<tr><td>Salary:</td> <td><input type="number" name="salary" required></td></tr>

<tr><td>

<input type="submit" name="submit" value="Save">

<input type="reset" value="Clear">
</td></tr>
</table>
</form>

<div style="text-align:center; margin:50px; padding:30px; background-color:black; margin-top:20px;">
<a href="view_employees.php" 
style= "font-weight:bold; font-size:28px; color:white;background-color:light green padding:10px 20px; border-radius:5px;">View Employees</a>
</div>

</body>
</html>