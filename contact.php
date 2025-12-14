<!DOCTYPE html>
<html>
<body>

<h2>Contact Form Data</h2>

<table border="1">
<tr><th>Field</th><th>Value</th></tr>

<tr><td>Name</td><td><?php echo $_POST['name']; ?></td></tr>
<tr><td>Email</td><td><?php echo $_POST['email']; ?></td></tr>
<tr><td>Message</td><td><?php echo $_POST['message']; ?></td></tr>

</table>

</body>
</html>