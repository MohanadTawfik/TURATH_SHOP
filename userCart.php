<?php

ob_start();
session_start();
$dir = 'rtl';
error_reporting(0);

if (!isset($_SESSION['userCart']) && (!isset($_SESSION["user_name"]))) {
    header("location:index.php");
    exit(0);
} else {

    $pageTitle = " سلة " . $_SESSION["user_name"];

    include 'init.php';
?>

    <section class="home hero">
        <div class="container">


            <div class="title-date primary mb-2">
                <a href="payment.php" class="product-card ">
                    <div class="total mb-3">
                        <h3 class="me-4"> الإجمالي: </h3>
                        <h3 class="date">
                            <span class="price"></span>
                            <span class="warning">ر.س</span>
                        </h3>
                    </div>
                    <div class="button">
                        <div class="button-layer"></div>
                        <button>شراء<i class="fas fa-shopping-cart"></i> </button>
                    </div>
                </a>
            </div>
            <main>
                <?php
                if (!empty($_SESSION['userCart'])) {
                    $carts = $_SESSION['userCart'];
                ?>
                    <div class="items-container">
                        <?php foreach ($carts as $cart) {
                            $item = get_one_from_table("*", "items", "WHERE Item_ID={$cart}", "", "Item_ID", "DESC");
                            if (!empty($item)) {
                        ?>
                                <div class="product-card card-item" id="item<?php echo $item['Item_ID'] ?>" price="<?php echo $item['Price']; ?>" rating=" <?php echo $item['Rating'] ?>">
                                    <div class="main-images">
                                        <img src="<?php echo $itemImg; ?><?php echo (!empty($item["Image"])) ? $item["Image"] : "data/uploads/itemsPhoto/item.webp"; ?>">
                                    </div>
                                    <div class="shoe-details">
                                        <div class="details">
                                            <span class="shoe_name"> <?php echo $item['Name'] ?></span>
                                            <span class="price_num"><?php echo $item['Price']; ?> ر.س </span>
                                        </div>
                                        <div class="price input-container input-group">
                                            <span style="width: 50%;" for="number"> <strong>الكمية :</strong></span>
                                            <input class="form-control " type="number" name="number" min="0" id="number" value="0">
                                        </div>
                                    </div>
                                </div>
                        <?php  }
                        } ?>
                    </div>
                <?php  } else { ?>
                    <div class="container text-center mt-5">
                        <span class="alert alert-info"> لا توجد منتجات في سلتك</span>
                    </div>
                <?php  } ?>

            </main>
        </div>
    </section>

<?php
}
include $tpl . 'footer.php';
?>