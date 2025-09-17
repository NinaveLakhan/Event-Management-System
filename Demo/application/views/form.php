<html>
    <head>
        <title>
            Demo project
        </title>
    </head>
    <body><center>
      <form method="POST" action="<?php echo site_url()?>/Homecontroller/insert/">
        <table border="1" cellspacing="10" cellpadding="10" align="center" height="20" width="0">
            <tr>
            <th>name</th>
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
            <td ><input type="submit"></td>
            <td><input type="submit" value="update"></td>
        </table>
      </form>
      <a href="<?php echo site_url()?>/Homecontroller/studdata/">view result</a>
      
      </center>
    </body>
    
</html>