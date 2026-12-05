<?php

// ob_start();
session_start();
$dir = 'rtl';
// error_reporting(0);
include 'init.php';
?>

<!-- HERO SECTION -->
<section class="hero">
  <div class="container">
    <div class="hero-section">
      <div class="content">
        <h4>تسوق وانت مرتاح. وبشكل أمن</h4>
        <h1>تراثنا حاضرنا ومستقبلنا</h1>
        <p>
          تراث هو موقع لبيع الالبسة التراثية
          <span>تراثنا منبع الحكاية</span>
        </p>
        <button class="btn">
          <a href="items.php">المناطق </a>
        </button>
      </div>
      <div class="hero-imege">
        <!-- <img src="./imeges/- الصورة الرئيسية هيئة التراث تحتفي باليوم العالمي للتراث بفعاليات ثقافية متنوعة.png" alt="" /> -->
        <div id="map" style="width:100%"></div>
      </div>
    </div>
    <div id="my-item" class="row profile-info">
      <div class="panel panel-default">
        <div class="panel-heading">
          <p> <i class="fas fa-user-tag"></i> المنتجات</p>
        </div>
        <div class="panel-body">
          <?php
          $items = get_from_table("*", "items", "", "", "Item_ID", "DESC");
          if (!empty($items)) {
          ?>
            <div class="slide-container swiper">
              <div class="slide-content">
                <div class="swiper-wrapper">
                  <?php foreach ($items as $item) { ?>
                    <div class="card swiper-slide">
                      <a href="items.php?page-id=<?php echo $item['Region']; ?>" tabindex="-1">
                        <div class="image-content">
                          <span class="overlay"></span>
                          <div class="card-image">
                            <img src='<?php echo $itemImg; ?><?php echo (!empty($item["Image"])) ? $item["Image"] : "data/uploads/itemsPhoto/item.webp"; ?>'>
                          </div>
                        </div>

                        <div class="card-content">
                          <h2 class="name primary"> <?php echo $item['Name'] ?></h2>
                          <span class="price-tag"><?php echo $item['Price']; ?> ر.س </span>
                          <p class="description"><?php echo $item['Description'] ?></p>
                        </div>
                      </a>
                    </div>
                  <?php } ?>
                </div>
              </div>

              <?php if (count_from_table("*", "items", "", "") > 3) { ?>
                <div class="swiper-button-next swiper-navBtn"></div>
                <div class="swiper-button-prev swiper-navBtn"></div>
                <div class="swiper-pagination"></div>
              <?php } ?>

            </div>
          <?php
          } else {
            echo "لا توجد اي منتجات حاليا";
          }
          ?>
        </div>
      </div>
    </div>
  </div>
</section>


<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $itemid = $_POST['Item_ID'];

  // check if there is session items 

  if (!isset($_SESSION['userCart']) || (empty($_SESSION['userCart']))) {
    $sessionItems = array($itemid);
    $_SESSION['userCart'] = $sessionItems;
  } else {
    $sessionItems = $_SESSION['userCart'];
    array_push($sessionItems, $itemid);
    $_SESSION['userCart'] = $sessionItems;
  }

  header("location:index.php");
}

include $tpl . 'footer.php';
ob_end_flush();
