<table border="1">

<th>ID</th>
<th>NAME</th>
<th>EMAIL</th>
<th>PASSWORD</th>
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
        <td><a href="<?php echo site_url()?>/interviewcontroller/edit/<?php echo $row->id ?>">EDIT</a></td>
        <td><a href="<?php echo site_url()?>/interviewcontroller/delete/<?php echo $row->id ?>">Delete</a></td>


    </tr>
    <?php
}
?>
</table>