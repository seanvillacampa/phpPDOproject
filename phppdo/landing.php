<?php

require 'insert.php';

require 'update.php';

require 'delete.php';

require 'select.php';

?>



<h2>Simple PDO CRUD</h2>



<?php

// CHECK IF EDIT MODE

$editUser = null;



if (isset($_GET['edit'])) {

  $user_id = $_GET['edit'];

  $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");

  $stmt->execute([$user_id]);

  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);

}

?>



<!-- ADD / UPDATE FORM -->

<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>



<form method="POST">

  

  <?php if (!empty($editUser)): ?>

    <input type="hidden" name="user_id" value="<?= $editUser['user_id'] ?>">

  <?php endif; ?>



  

  <label>Name:</label>

  <input type="text" name="name" value="<?= !empty($editUser) ? $editUser['name'] : '' ?>" required><br>



  

  <label>Email:</label>

  <input type="email" name="email" value="<?= !empty($editUser) ? $editUser['email'] : '' ?>" required><br>



  

  <label>Product:</label>

  <input type="text" name="product" placeholder="Product" required><br>



  

  <label>Amount:</label>

  <input type="number" step="0.01" name="amount" placeholder="Amount" required><br>



  <!-- Submit buttons -->

  <?php if (!empty($editUser)): ?>

    <button type="submit" name="update">Update</button>

    <a href="landing.php">Cancel</a>

  <?php else: ?>

    <button type="submit" name="add">Add</button>

  <?php endif; ?>

</form>



<hr>



<!-- USER TABLE -->

<h3>User List</h3>



<table border="1" cellpadding="10">

  <tr>

    <th>user_id</th>

    <th>Name</th>

    <th>Email</th>

    <th>Action</th>

  </tr>



  <?php foreach ($users as $users): ?>

  <tr>

    <td><?= $users['user_id'] ?></td>

    <td><?= $users['name'] ?></td>

    <td><?= $users['email'] ?></td>

    <td>

      <a href="?edit=<?= $users['user_id'] ?>">Edit</a> |

      <a href="?delete=<?= $users['user_id'] ?>">Delete</a>

    </td>

  </tr>

  <?php endforeach; ?>

</table>