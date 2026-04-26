<?php
include 'db.php';

$result=$conn->query("select * from menu");
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="table.css">
  </head>

  <body>
    <header>
      <!-- place navbar here -->
    </header>
    <main>
      <div
        class="container"
      >
        <div
          class="table-responsive"
        >
          <table
            class="table table-primary"
          >
            <thead>
              <tr>
                <th scope="col">Id</th>
                <th scope="col">Name</th>
                <th scope="col">Description</th>
                <th scope="col">Price</th>
                <th scope="col">Category</th>
                <th scope="col">User Id</th>
              </tr>
            </thead>
            <?php
            while ($row=$result->fetch_assoc()) {
              
            ?>
            <tbody>
              <tr class="">
                <td scope="row"><?= $row["id"] ?></td>
                <td><?= $row["name"] ?></td>
                <td><?= $row["Description"] ?></td>
                <td><?= $row["price"] ?></td>
                <td><?= $row["category"] ?></td>
                <td><?= $row["user_id"] ?></td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
        
      </div>
      
    </main>
    <footer>
      <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
  </body>
</html>
