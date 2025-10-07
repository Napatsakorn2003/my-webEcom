

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <?php
    $sql = "SELECT * FROM img_promotion";
    $result = mysqli_query($conn, $sql);
    $active = 'active';
    $index = 0;
    while ($row = mysqli_fetch_array($result)) {
      echo '<button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="'.$index.'" class="'.$active.'" aria-current="true" aria-label="Slide '.($index + 1).'"></button>';
      $active = '';
      $index++;
    }
    ?>
  </div>
  
  <div class="carousel-inner">
    <?php
    // Re-execute the query to fetch images again
    $result = mysqli_query($conn, $sql);
    $active = 'active';
    while ($row = mysqli_fetch_array($result)) {
    ?>
    <div class="carousel-item <?= $active ?>">
      <img src="img/<?= $row['pmt_img'] ?>" alt="" class="d-block w-100">
      <div class="carousel-caption d-none d-md-block">
        <!-- <h5><?= $row['name_tmp'] ?></h5> -->
        <!-- <p><?= $row['description'] ?></p> -->
      </div>
    </div>
    <?php
    $active = '';
    }
    ?>
  </div>
  
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
