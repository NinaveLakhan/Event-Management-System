<html>
    <head>
        <title>Crud operation</title>
    </head>
    <body>
        <form method="post" action="<?php echo site_url()?>/poojacontroller/insert/">
            <table border="0" cellspacing="5" cellpadding="5" align="center">
                <tr>
                <th>Name</th>
                <td><input type="text" name="naav"></td>
                </tr>
                <tr>
                <th>Email</th>
                <td><input type="text" name="ema"></td>
                </tr>
                <tr>
                <th>Password</th>
                <td><input type="text" name="pwd"></td>
                </tr>
                <tr>
                <td><td><input type="submit"></td></td>
                </tr>
            </table>
        </form>
        <!-- <a href="<?php echo site_url()?>/crudcontroller/disp1/">view</a> -->
    </body>
</html>