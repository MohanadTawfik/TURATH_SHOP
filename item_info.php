<?php

ob_start();
session_start();
$pageTitle = "معلومات المنتج";
$dir = 'rtl';
$noNavbar = "";
// error_reporting(0);

include 'init.php';
?>


<?php
if (isset($_GET['item'])) {

    // check if get request itemid is numeric & get the integer value of it
    $itemid = (is_numeric($_GET["item"])) ? intval($_GET['item']) : 0;
    $stmt = $con->prepare("SELECT * FROM items WHERE Item_ID = ?  LIMIT 1");
    $stmt->execute(array($itemid));
    $info = $stmt->fetch();
    $count = $stmt->rowCount();
    if ($count > 0) {
        $region = get_one_from_table("*", "region", "WHERE RE_ID = {$info['Region']} ", "", "RE_ID", "DESC");
        $user = get_one_from_table("*", "users", "WHERE UserID = {$info['User_ID']} ", "", "UserID", "DESC");
        $item_id = $info['Item_ID']; ?>
        <section class="home hero">
            <main>
                <div class="container">
                    <div class="row">
                        <div class="profile ">
                            <div class="user ">
                                <div class="profile-user">
                                    <img src="<?php echo $itemImg; ?><?php echo (!empty($info["Image"])) ? $info["Image"] : "img.png"; ?>">
                                </div>
                                <!-- <div class="profile-name">
                                    <span id="username_profile"><?php echo $info['Name']  ?></span>
                                    <a id="edituser" href="item_info.php?itemid=<?php echo $info['Item_ID']; ?>&edit">
                                        <i class="fas fa-user-edit"></i>
                                    </a>
                                </div> -->
                                <div class="profile-name item-like">
                                    <span id="username_profile"><i class="fa fa-heart" aria-hidden="true"></i></span>
                                    <i id="edituser" class="fa fa-heart" aria-hidden="true"></i>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="information row profile-info">
                        <div class="panel panel-default hero-card">
                            <div class="panel-heading">
                                <i class="fas fa-tag"></i>
                                <p> بيانات المنتج</p>
                            </div>
                            <div class="panel-body rating-item" rating="<?php echo $info['Rating'] ?>">
                                <ul class="list-unstyled">
                                    <li>
                                        <span><i class="fa fa-tag primary" aria-hidden="true"></i> اسم المنتج :</span>
                                        <strong> <span><?php echo $info['Name']; ?></span></strong>
                                    </li>
                                    <li>
                                        <span> <i class="fa fa-book primary" aria-hidden="true"></i> وصف المنتج :</span>
                                        <strong><span><?php echo $info['Description']; ?></span></strong>
                                    </li>
                                    <li>

                                        <span> <i class="fas fa-money-check  primary"></i> السعر :</span>
                                        <strong><span><?php echo $info['Price']; ?></span></strong>
                                    </li>
                                    <li>
                                        <span> <i class="fa fa-map primary" aria-hidden="true"></i> المنطقة :</span>
                                        <strong><span><?php echo $region['RE_NAME']; ?></span></strong>
                                    </li>
                                    <li>
                                        <span> <i class="fas fa-user primary" primary></i> البائع : </span>
                                        <strong> <span><?php echo $user['Username']; ?></span></strong>
                                    </li>
                                    <li>
                                        <span> <i class="fa fa-heart primary" aria-hidden="true"></i> التقييم : </span>
                                        <div class="stars">
                                            <div class="star-inner"></div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div id="my-comment" class="row profile-info ">
                        <div class="panel panel-default hero-card">
                            <div class="panel-heading">
                                <i class="fa fa-commenting" aria-hidden="true"></i>
                                <p> الأراء والتعليقات</p>
                            </div>
                            <div class="panel-body">
                                <?php
                                $comments = get_from_table("Comment", "comments", "WHERE Item_ID = $item_id ", "", "Item_ID", "DESC");
                                if (!empty($comments)) {
                                    foreach ($comments as $comment) { ?>
                                        <div class="comment-box">
                                            <p class="member-c"> <i class="fa fa-commenting "></i> <?php echo $comment['Comment']; ?></p>
                                        </div>
                                    <?php }
                                } else { ?>
                                    <span class="w-auto">
                                        <div class="alert btn-warning"> لا يوجد اي تعليقات حاليا</div>
                                    </span>
                                <?php  }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div id=" my-item" class="row profile-info">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <i class="fas fa-user-tag"></i>
                                <p>المنتجات</p>
                            </div>
                            <div class="panel-body">
                                <?php
                                $items = get_from_table("*", "items", "WHERE Region = {$info['Region']} ", "AND Item_ID != {$info['Item_ID']}", "Item_ID", "DESC");
                                if (!empty($items)) {
                                ?>
                                    <div class="slide-container swiper">
                                        <div class="slide-content">
                                            <div class="swiper-wrapper">
                                                <?php foreach ($items as $item) { ?>
                                                    <div class="card swiper-slide">
                                                        <a href="item_info.php?item=<?php echo $item['Item_ID']; ?>" tabindex="-1">
                                                            <div class="image-content">
                                                                <span class="overlay"></span>
                                                                <div class="card-image">
                                                                    <img src='<?php echo $itemImg; ?><?php echo (!empty($item["Image"])) ? $item["Image"] : "data/uploads/itemsPhoto/item.webp"; ?>'>
                                                                </div>
                                                            </div>

                                                            <div class="card-content">
                                                                <h2 class="name primary"> <?php echo $item['Name'] ?></h2>
                                                                <span class="price-tag"> <?php echo $item['Price']; ?> ر.س </span>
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
                                } else { ?>
                                    <span class="w-auto">
                                        <div class="alert btn-warning"> لا يوجد اي منتجات غير هذا المنتج في هذه المنطقة</div>
                                    </span>
                                <?php  }
                                ?>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
        </section>
<?php }
}
if (isset($_GET['do'])) {
    if ($_GET['do'] == "avatar") {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $id   = $_POST['itemid'];
            $name   = $_POST['username'];
            // Uploads Variable
            $avatar_name = $_FILES['avatar']['name'];
            $avatar_tmp = $_FILES['avatar']['tmp_name'];
            $avatar_size = $_FILES['avatar']['size'];

            // list of allowed extension to upload
            $allowed_extension = ["jpeg", "jpg", "png", "gif", "ico"];

            // get avatar extension
            $avatar_extension = pathinfo($avatar_name, PATHINFO_EXTENSION);

            // validate the form 
            $formErrors = [];
            if (!empty($avatar_name) && !in_array($avatar_extension, $allowed_extension)) {
                $formErrors[] = 'هذه الصيفة <b> غير مسموح بها</b>';
            }

            if ($avatar_size > 4194304) { // 4MB
                $formErrors[] = "الحجم لا يجب ان يكون اكبر من <b>4MB</b>";
            }

            foreach ($formErrors as $error) {
                if (!empty($error)) {
                    echo " <div class='container'>";
                    echo  "<div class ='alert alert-danger' role='alert'>$error</div>";
                    echo " </div>";
                }
            }


            // check if no error 
            if (empty($formError)) {
                $avatar = $name . "-" . date("Y.m.d") . "-" . date("h.i.sa");
                $avatar .= "." . $avatar_extension;
                move_uploaded_file($avatar_tmp, $avatars . $avatar);
                // update database with this info
                $stmt = $con->prepare("UPDATE users SET Image = ? WHERE itemid = ?");
                $stmt->execute(array($avatar, $id));
                if ($stmt) {
                    header("location:userProfile.php?itemid=$id");
                }
            }
        } else {
            header("location:userProfile.php?itemid=$id");
        }
    } elseif ($_GET['do'] == "update") {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // get variables from from
            $id     = $_POST['itemid'];
            $user   = $_POST['username'];
            $email  = $_POST['email'];
            $full   = $_POST['full'];

            // password trick
            $pass = (empty($_POST['newPassword'])) ? $_POST['oldPassword'] : sha1($_POST['newPassword']);

            // validate the form 
            $formErrors = [];
            if (empty($user)) {
                $formErrors[] = 'اسم المستخدم يجب الا يكون  <b>فارغا</b>';
            }
            if (empty($email)) {
                $formErrors[] = 'الإيميل يجب الا يكون  <b>فارغا</b>';
            }
            if (empty($full)) {
                $formErrors[] = 'الاسم الكامل يجب الا يكون  <b>فارغا</b>';
            }
            if (strlen($user) < 4) {
                $formErrors[] = 'اسم المستخدم يجب الا يكون  <b> اقل من 4 احرف </b>';
            }
            if (strlen($user) > 20) {
                $formErrors[] = 'اسم المستخدم يجب الا يكون  <b> اكبر من 20 حرف </b>';
            }

            foreach ($formErrors as $error) {
                if (!empty($error)) {
                    echo " <div class='container'>";
                    echo  "<div class ='alert alert-danger' role='alert'>$error</div>";
                    echo " </div>";
                }
            }

            // check if no error 
            if (empty($formError)) {
                $stmt2 = $con->prepare("SELECT * FROM users WHERE Username =? AND itemid !=?");
                $stmt2->execute(array($user, $id));
                if ($stmt2->rowCount() == 1) {
                    redirectHome("warning", "عذراَ هذا المستحدم موجود مسبقا", "members.php");
                } else {
                    // update database with this info
                    $stmt = $con->prepare("UPDATE users SET Username = ? , UserEmail = ? , FUllName = ?, `password` = ? WHERE itemid = ?");
                    $stmt->execute(array($user, $email, $full, $pass, $id));
                    if ($stmt) {
                        header("location:userProfile.php?itemid=$id");
                    }
                }
            }
        } else {
            header("location:userProfile.php?itemid=$id");
        }
    }
}
?>

<?php
include $tpl . 'footer.php';
ob_end_flush();
