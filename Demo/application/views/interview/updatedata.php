<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT DATA</title>
</head>
<body>
    <form action="<?php echo site_url()?>/interviewcontroller/update/<?php echo $edit->id ?>" method="post">

    <table border="1" cellspacing="10" cellpadding="5">
        <tr>
            <th>Name</th>
            <td><input type="text" value="<?php echo $edit->name ?>" name="name"></td>
        </tr>
        <tr>
            <th>EMAIL</th>
            <td><input type="text" value="<?php echo $edit->email ?>" name="email"></td>
        </tr>
        <tr>
            <th>PASSWORD</th>
            <td><input type="text" value="<?php echo $edit->password ?>" name="pass"></td>
        </tr>
        <td><input type="submit" value="update"></td>
    </table>
     

    </form>
</body>
</html>