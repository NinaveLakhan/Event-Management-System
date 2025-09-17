<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="post" action="<?php echo site_url()?>/crudcontroller/login">
        <table border="2 solid black" cellspacing="5" cellpadding="5" align="center">

            <th colspan="2">
                <?php
                    echo $error;
                ?>

            </th>
            <tr>
                <th>Email</th>
                <td>
                    <input type="text" name="email">
                </td>
            </tr>
            <tr>
                <th>Password</th>
                <td>
                    <input type="password" name="pwd">
                </td>
            </tr>
            <td>
                <input type="submit" value="login">
            </td>
        </table>
    </form>
</body>
</html>