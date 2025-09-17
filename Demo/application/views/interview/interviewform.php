<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT DATA</title>
</head>
<body>
    <form action="<?php echo site_url()?>/interviewcontroller/insert/" method="post">

    <table border="1" cellspacing="10" cellpadding="5">
        <tr>
            <th>Name</th>
            <td><input type="text" name="name"></td>
        </tr>
        <tr>
            <th>EMAIL</th>
            <td><input type="text" name="email"></td>
        </tr>
        <tr>
            <th>PASSWORD</th>
            <td><input type="text" name="pass"></td>
        </tr>
        <td><input type="submit" value="submit"></td>
    </table>
    <a href="<?php echo site_url() ?>/interviewcontroller/viewdata/">VIEW</a>

    </form>
</body>
</html>