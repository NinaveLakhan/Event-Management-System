<table border="1" cellpadding="5" cellspacing="5">
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Password</th>
    <th colspan="2">Action</th>

    <?php 
     foreach($data as $row)
     {
?>
        <tr>
            <td><?php echo $row->id ?></td>
            <td><?php echo $row->name ?></td>
            <td><?php echo $row->email ?></td>
            <td><?php echo $row->password ?></td>
            <td><a href="<?php echo site_url()?>/Homecontroller/edit/<?php echo $row->id ?>">Edit</a></td>
            <td><a href="<?php echo site_url()?>/Homecontroller/delete/">Delete</a></td>

        </tr>
        <?php
     }

    
    ?>
</table>