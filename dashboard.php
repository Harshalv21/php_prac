<?php
include 'db.php';

if(! isset($_SESSION["id"])){
  header("Location:login.php");
}

$result=$conn->query("select menu.*,user.name AS username from menu join user on menu.user_id=user.id");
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
      <nav
        class="navbar navbar-expand-sm navbar-light bg-light"
      >
        <div class="container">
          <h4>Hello, <?= $_SESSION["name"] ?></h4>
          <button
            class="navbar-toggler d-lg-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#collapsibleNavId"
            aria-controls="collapsibleNavId"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
              <li class="nav-item">
                <a class="nav-link active" href="add.php" aria-current="page"
                  >Add
                  <span class="visually-hidden">(current)</span></a
                >
              </li>
              <li class="nav-item">
                <a class="nav-link" href="view.php">View</a>
              
            </ul>
            <form class="d-flex my-2 my-lg-0">
              <a href="csv.php" class="btn btn-outline-success my-2 my-sm-0 mx-2">
              csv
             </a>
              <a href="pdf.php" class="btn btn-outline-success my-2 my-sm-0 mx-2">
              Pdf
             </a>
             <a href="logout.php" class="btn btn-outline-danger my-2 my-sm-0">
              LogOut
             </a>
            </form>
          </div>
        </div>
      </nav>
      
    </header>
    <main>
      <div
        class="container mt-5"
      >
       <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
        <ol class="carousel-indicators">
          <li
            data-bs-target="#carouselId"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="First slide"
          ></li>
          <li
            data-bs-target="#carouselId"
            data-bs-slide-to="1"
            aria-label="Second slide"
          ></li>
          <li
            data-bs-target="#carouselId"
            data-bs-slide-to="2"
            aria-label="Third slide"
          ></li>
        </ol>
        <div class="carousel-inner" role="listbox">
          <div class="carousel-item active">
            <img
              src="https://t3.ftcdn.net/jpg/02/52/38/80/360_F_252388016_KjPnB9vglSCuUJAumCDNbmMzGdzPAucK.jpg"
              class="w-100 d-block"
              alt="First slide"
              height="500px"
            />
          </div>
          <div class="carousel-item">
            <img
              src="https://thumbs.dreamstime.com/b/junk-food-unhealthy-large-table-assorted-take-out-such-as-pizza-french-fries-onion-rings-burgers-snacks-dark-322444946.jpg"
              class="w-100 d-block"
              alt="Second slide"
              height="500px"
            />
          </div>
          <div class="carousel-item">
            <img
              src="https://www.shutterstock.com/image-photo/assortment-vibrant-gourmet-dishes-showcasing-600w-2473449039.jpg"
              class="w-100 d-block"
              alt="Third slide"
              height="500px"
            />
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#carouselId"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#carouselId"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
       </div>
       
      </div>
      
      <div
        class="container my-4"
      >
      
        <div
          class="row justify-content-center align-items-center g-2"
        >
        <?php
      while($row=$result->fetch_assoc()){
        ?>
          <div class="col-md-4"><div class="card">
            <img class="card-img-top" src="uploads/<?= $row["image"] ?>" alt="Title"
            style="height:200px; object-fit:cover;" />
            <div class="card-body">
              <h4 class="card-title"><?= $row["name"] ?></h4>
              <p class="card-text"><?= $row["Description"] ?></p>
              <h4><?= $row["price"] ?></h4>
              <?php if($_SESSION["id"]==$row["user_id"]){ ?>
              <a
                name=""
                id=""
                class="btn btn-primary"
                href="edit.php?id=<?= $row['id'] ?>"
                role="button"
                >Edit</a
              >
              <a
                name=""
                id=""
                class="btn btn-primary"
                href="delete.php?id=<?= $row['id']?>"
                role="button"
                >Delete</a
              >
              <?php } ?>
            </div>
          </div>
          </div>
          <?php } ?>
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
