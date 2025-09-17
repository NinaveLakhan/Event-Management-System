<table border="2 solid black" cellspacing="5" cellpadding="5" align="center">
<th>Id</th>
<th>Name</th>
<th>Email</th>
<th>password</th>
<th>delete</th>
<th>EDIT</th>
<?php
    foreach($data as $row)
    {
       
?>
        <tr>
            <td><?php echo $row->id?></td>
            <td><?php echo $row->name?></td>
            <td><?php echo $row->email?></td>
            <td><?php echo $row->password?></td>
            <td><a href="<?php echo site_url()?>/filecontroller/del/<?php echo $row->id?>">delete</a></td>
            <td><a href="<?php echo site_url()?>/filecontroller/edit/<?php echo $row->id?>">Edit</a></td>
        </tr>
<?php
}
?>
</table>