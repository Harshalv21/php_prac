<?php
session_start();
include 'db.php';

if(isset($_GET["id"])){
  $id = $_GET["id"];
  $user_id = $_SESSION["id"];

  $sql = $conn->prepare("SELECT * FROM menu WHERE id=? AND user_id=?");
  $sql->bind_param('ii',$id,$user_id);
  $sql->execute();
  $user = $sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){

  $name=$_POST["name"];
  $desc=$_POST["desc"];
  $price=$_POST["price"];
  $cat=$_POST["category"];
  $user_id = $_SESSION["id"];

  // IMAGE HANDLE
  if(!empty($_FILES["image"]["name"])){
    $image = time()."_".$_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], "uploads/$image");
  } else {
    $image = $user["image"]; // old image
  }

  $sql = $conn->prepare("
    UPDATE menu 
    SET name=?, description=?, price=?, category=?, image=? 
    WHERE id=? AND user_id=?
  ");

  $sql->bind_param('ssdssii',$name,$desc,$price,$cat,$image,$id,$user_id);

  if($sql->execute()){
    header("Location: dashboard.php");
    exit();
  }
}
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
  </head>

  <body>
    <header>
      <!-- place navbar here -->
    </header>
    <main>
      <div
        class="container col-4 my-4 p-4 shadow border"
      >
        <h4>Update Dishes</h4>
        <form action="" method="post" enctype="multipart/form-data">
          <div class="form-floating mb-3">
            <input
              type="text"
              class="form-control"
              name="name"
              id="formId1"
              placeholder=""
              value=<?= $user["name"] ?>
            />
            <label for="formId1">Name</label>
          </div>
          <div class="form-floating mb-3">
            <input
              type="text"
              class="form-control"
              name="desc"
              id="formId1"
              placeholder=""
              value=<?= $user["Description"] ?>
            />
            <label for="formId1">Description</label>
          </div>
          <div class="form-floating mb-3">
            <input
              type="text"
              class="form-control"
              name="price"
              id="formId1"
              placeholder=""
              value=<?= $user["price"] ?>
            />
            <label for="formId1">Price</label>
          </div>
          
          <div class="mb-3">
            <label for="" class="form-label">Choose file</label>
            <input
              type="file"
              class="form-control"
              name="image"
              id=""
              placeholder=""
              value=<?= $user["price"] ?>
              aria-describedby="fileHelpId"
            />
            <div id="fileHelpId" class="form-text">Help text</div>
          </div>
          <select name="category" id="">
            <option value="">Select Category</option>
            <option value="Starter">Starter</option>
            <option value="Main">Main</option>
            <option value="Desert">Desert</option>
            <option value="Drinks">Drinks</option>
          </select><br>
          <button
            type="submit"
            class="btn btn-primary mt-2"
          >
            Submit
          </button>
          
        </form>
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
