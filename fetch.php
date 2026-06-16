<?php

include "config.php";

$result = mysqli_query($conn,"SELECT * FROM crud_ajax");

while($row = mysqli_fetch_assoc($result))
{
?>

<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['name']; ?></td>
    <td><?= $row['father_name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone_no']; ?></td>

    <td>

        <button
        class="edit"
        data-id="<?= $row['id']; ?>"
        data-name="<?= $row['name']; ?>"
        data-father_name="<?= $row['father_name']; ?>"
        data-email="<?= $row['email']; ?>"
        data-phone_no="<?= $row['phone_no']; ?>">
        Edit
        </button>

        <button
        class="delete"
        data-id="<?= $row['id']; ?>">
        Delete
        </button>

    </td>
</tr>

<?php
}
?>