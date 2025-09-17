<html>
    <head>
        <title>Crud operation</title>
    </head>
    <body>
        <form method="post" action="<?php echo site_url()?>/filecontroller/insert">
            <table border="0" cellspacing="5" cellpadding="5" align="center">
                <tr>
                <th>Name</th>
                <td><input type="text" name="name"></td>
                </tr>
                <tr>
                <th>Email</th>
                <td><input type="text" name="email"></td>
                </tr>
                <tr>
                <th>Password</th>
                <td><input type="text" name="pwd"></td>
                </tr>
                <tr>
                <td><td><input type="submit"></td></td>
                </tr>
            </table>
            <center><a href="<?php echo site_url()?>/filecontroller/disp3/">view</a></center>    
        </form>
        
    </body>
</html>