
<head>
<title>Questionnaire Result</title>
</head>

<body>

<h2>Submitted Questionnaire Data</h2>

<table border="1" cellpadding="5">
<tr>
    <th>Field</th>
    <th>Value</th>
</tr>

<tr>
    <td>Full Name</td>
    <td><?php echo $_POST['name']; ?></td>
</tr>

<tr>
    <td>Email</td>
    <td><?php echo $_POST['email']; ?></td>
</tr>

<tr>
    <td>Phone</td>
    <td><?php echo $_POST['phone']; ?></td>
</tr>

<tr>
    <td>Rating</td>
    <td><?php echo $_POST['rate']; ?></td>
</tr>

<tr>
    <td>Preferred Facilities</td>
    <td>
        <?php
        if (!empty($_POST['facilities'])) {
            echo implode(", ", $_POST['facilities']);
        } else {
            echo "None";
        }
        ?>
    </td>
</tr>

<tr>
    <td>Additional Feedback</td>
    <td><?php echo $_POST['feedback']; ?></td>
</tr>

</table>

</body>
</html>