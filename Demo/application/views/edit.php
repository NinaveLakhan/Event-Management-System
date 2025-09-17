<html>
    <head>
        <title>Crud Operation</title>
    </head>
    <body>
        <form method="post" action="<?php echo site_url()?>/Homecontroller/update/<?php $data->id ?>">
            <table border="2 solid black" cellspacing="5" cellpadding="5" align="center">

                <td><input type="hidden" name="id" value="<?php echo $data->id ?>"></td>
                <th>Update</th>
                <tr>
                    <th>Name</th>
                    <td><input type="text" name="naav" value="<?php echo $data->name ?>"></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><input type="text" name="ema" value="<?php echo $data->email ?>"></td>
                </tr>
                <tr>
                    <th>Password</th>
                    <td><input type="text" name="pwd" value="<?php echo $data->password ?>"></td>
                </tr>
                <td><input type="submit" value="update"> </td>
            </table>
        </form>
    </body>
</html>