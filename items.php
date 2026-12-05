<?php

// ob_start();
session_start();
$dir = 'rtl';
// error_reporting(0);
include 'init.php';
?>

<section class="hero">
  <div class="container">
    <?php if (isset($_GET["page-id"])  && is_numeric($_GET['page-id'])) {
      $page_id = intval($_GET['page-id']);
      $region = get_one_from_table("*", "region", "WHERE RE_ID = {$page_id} ", "", "RE_ID", "");
      $page_name = (!empty($region)) ? $region['RE_NAME'] : "لا توجد منتجات";
      $items = get_from_table("*", "items", "WHERE Region = {$page_id} ", "", "Item_ID", "DESC");
      $pageTitle = "منتجات " . $page_name;
    } else if (isset($_GET["category"])  && isset($_GET['page-name']) && is_numeric($_GET['category'])) {
      $page_id = intval($_GET['category']);
      $page_name = $_GET['page-name'];
      $items = get_from_table("*", "items", "WHERE Cat_ID = {$page_id} ", "", "Item_ID", "DESC");
      $pageTitle = "منتجات " . $page_name;
    } else {
      $pageTitle = " كافة المنتجات ";
      $items = get_from_table('*', "items", "", "", "Item_ID", 'DESC');
    } ?>

    <main>
      <div class="logo navbar-brand">
        <h2 class=" text-center primary mb-2"> <i class=" fa-solid fa-shirt"></i> <?php echo $pageTitle; ?></h2>
      </div>

      <div class="items-container">
        <?php
        if (!empty($items)) : ?>
          <?php foreach ($items as $item) : ?>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
              <input type="hidden" name="Item_ID" value="<?php echo $item['Item_ID'] ?>">
              <input type="hidden" name="region_id" value="<?php echo $item['Region'] ?>">
              <a href="item_info.php?item=<?php echo $item['Item_ID']; ?>" class="button">
                <div class="product-card rating-item" id="item<?php echo $item['Item_ID'] ?>" rating="<?php echo $item['Rating'] ?>">
                  <div class="main-images">
                    <img src="<?php echo $itemImg; ?><?php echo (!empty($item["Image"])) ? $item["Image"] : "data/uploads/itemsPhoto/item.webp"; ?>">
                  </div>
                  <div class="shoe-details">
                    <div class="details">
                      <span class="shoe_name"> <?php echo $item['Name'] ?></span>
                      <span class="price_num"><?php echo $item['Price']; ?> ر.س </span>
                    </div>
                    <div class="price">
                      <div class="stars">
                        <div class="star-inner"></div>
                      </div>
                      <p> <?php echo $item['Description'] ?></p>
                    </div>
                  </div>
                  <div class="button">
                    <div class="button-layer"></div>
                    <button type="submit">إظافة للسلة <i class="fas fa-shopping-cart"></i> </button>
                  </div>
                </div>
              </a>
            </form>
        <?php
          endforeach;
        endif;
        ?>
      </div>
    </main>
  </div>
</section>

<?php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $itemid = $_POST['Item_ID'];
  $region_id = $_POST['region_id'];

  // check if there is session items 

  if (!isset($_SESSION['userCart']) || (empty($_SESSION['userCart']))) {
    $sessionItems = array($itemid);
    $_SESSION['userCart'] = $sessionItems;
  } else {
    $sessionItems = $_SESSION['userCart'];
    array_push($sessionItems, $itemid);
    $_SESSION['userCart'] = $sessionItems;
  }

  header("location:items.php?page-id={$region_id}");
}

include $tpl . 'footer.php';
// ob_end_flush();

?>