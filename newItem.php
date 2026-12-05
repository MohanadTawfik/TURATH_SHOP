<?php
ob_start();
session_start();
$pageTitle = "منتج جديد ";
$dir = 'rtl';
// error_reporting(0);

if (!isset($_SESSION["user_name"])) {
    header("location:index.php");
    exit(0);
} else {

    include 'init.php';
?>

    <section class="home hero">
        <div class="container">

            <main>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    $id = $_POST['userid'];
                    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
                    $desc = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_STRING);
                    $price =  filter_input(INPUT_POST, 'price', FILTER_SANITIZE_NUMBER_INT);
                    $region = filter_input(INPUT_POST, 'region', FILTER_SANITIZE_NUMBER_INT);
                    $cat = filter_input(INPUT_POST, 'category', FILTER_SANITIZE_NUMBER_INT);

                    // Uploads Variable
                    $avatar_name = $_FILES['image']['name'];
                    $avatar_type = $_FILES['image']['type'];
                    $avatar_tmp = $_FILES['image']['tmp_name'];
                    $avatar_size = $_FILES['image']['size'];

                    // list of allowed extension to upload
                    $allowed_extension = ["jpeg", "jpg", "png", "gif", "ico", "webp"];
                    // get avatar extension
                    // $avatar_extension = strtolower(end(explode('.', $avatar_name)));
                    $avatar_extension = pathinfo($avatar_name, PATHINFO_EXTENSION);




                    $form_errors = [];
                    if (empty($name)) {
                        $formErrors[] = 'إسم المنتج لايجب أن يكون  <b>فارغاً</b>';
                    }
                    if (strlen($desc) < 10) {
                        $form_errors[] = "وصف المنتج ينبغي أن يكون على الأقل 10 أحرف";
                    }
                    if (empty($region)) {
                        $formErrors[] = 'يجب عليك إختيار المنطقة او المدينة';
                    }
                    if (empty($price)) {
                        $formErrors[] = 'سعر المنتج لايجب أن يكون  <b>فهرغاً</b>';
                    }
                    if (empty($cat)) {
                        $formErrors[] = 'يجب عليك إختيار القسم';
                    }
                    if (empty($avatar_name)) {
                        $formErrors[] = 'الصورة  <b> مطلوبة</b>';
                    }
                    if (!empty($avatar_name) && !in_array($avatar_extension, $allowed_extension)) {
                        $formErrors[] = 'هذه الصيفة <b> غير مسموح بها</b>';
                    }
                    if ($avatar_size > 4194304) { // 4MB
                        $formErrors[] = "الحجم لا يجب ان يكون اكبر من <b>4MB</b>";
                    }



                    // check if no error 
                    if (empty($formError)) {
                        $image = rand(0, 100000000000) . '_' . $avatar_name;
                        $image = $image .= "." . $avatar_extension;

                        move_uploaded_file($avatar_tmp, $itemImg . $image);

                        // insert Item info to database 
                        $stmt = $con->prepare("INSERT INTO items(`Name` , `Description` , Price , Region , Cat_ID , `User_ID`,`Image`) VALUES(?, ?, ?, ?, ?, ?, ?)");
                        $stmt->execute(array($name, $desc, $price, $region, $cat, $id, $image));
                        if ($stmt) {
                            $successMsg = " تم اضافة المنتج";
                        }
                    }
                }
                ?>

                <h1 class="text-center"><?php echo $pageTitle; ?></h1>
                <div class="row live-review">
                    <!-- live review -->
                    <div>
                        <div class="product-card live-preview">
                            <div class="main-images">
                                <img class="live-image" src=" <?php echo $itemImg . "item.webp"; ?>" alt="logo">">
                            </div>
                            <div class="shoe-details">
                                <div class="details">
                                    <span class="shoe_name live-title"> اسم المنتج</span>
                                    <span class="price_num "><span class="live-price">0</span> ر.س</span>
                                </div>
                                <div class="price">
                                    <div class="stars">
                                        <div class="star-inner"></div>
                                    </div>
                                    <p class="live-desc">الوصف</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <form class="from-horizontal main-form" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data" method="POST">
                            <input type="hidden" name="userid" value="<?php echo $_SESSION['ID']; ?>">
                            <div class="mb-3 row ">
                                <label for="Name">اسم المنتج</label>
                                <div class=" input-container ">
                                    <input type="text" name="name" class="form-control live" required pattern=".{4,}" title="This Field Require At Least 4 Characters" data-class=".live-title" id="Name" autocomplete="off" placeholder="اسم المنتج">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="description">وصف المنتج</label>
                                <div class=" input-container ">
                                    <textarea name="description" class="form-control live" required pattern=".{10,}" title="This Field Require At Least 10 Characters" data-class=".live-desc" id="description" placeholder="وصف المنتج "></textarea>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="price">سعر المنتج</label>
                                <div class=" input-container input-group ">
                                    <input type="text" name="price" class="form-control live" required data-class=".live-price" id="price" placeholder="سعر المنتج   ">
                                    <span class="input-group-text ">ر.س</span>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="category">المنطقة</label>
                                <div class=" input-container ">
                                    <select class="form-select" name="region" id="region" required aria-label="Default select example">
                                        <option selected>إختر المنطقة </option>
                                        <?php
                                        foreach (get_from_table("*", "region", "", "", "RE_ID", "ASC") as $region) { ?>
                                            <option value=" <?php echo $region['RE_ID']; ?>">
                                                <?php echo $region['RE_NAME']; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="category">القسم</label>
                                <div class=" input-container ">
                                    <select class="form-select" name="category" id="category" required aria-label="Default select example">
                                        <option selected>إختر القسم </option>
                                        <?php
                                        $stmt_cat = $con->prepare("SELECT * FROM categories ");
                                        $stmt_cat->execute();
                                        $cats = $stmt_cat->fetchAll();
                                        foreach ($cats as $cat) { ?>
                                            <option value=" <?php echo $cat['ID']; ?>">
                                                <?php echo $cat['Name']; ?>
                                            </option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class=" mb-3 row">
                                <label for="image">صورة المنتج</label>
                                <div class="input-container ">
                                    <input type="file" name="image" class="form-control" required accept=".jpg, .jpeg, .png , .gif, .ico, .webp" data-class=".live-image" id="image">
                                </div>
                            </div>
                            <div class="row">
                                <span></span>
                                <div class="input-container">
                                    <button type="submit" class="btn btn-primary mb-3"> حفظ <i class="fa fa-save"></i> </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- start looping throw errors  -->
                <?php
                if (!empty($form_errors)) {
                    echo '<div class="container">';
                    foreach ($form_errors as $error) {
                        echo  "<div class ='alert alert-danger' role='alert'>$error</div>";
                    }
                    echo '</div>';
                }
                if (isset($successMsg)) {
                    echo '<div class="container">';
                    echo "<div class='alert alert-success'>" . $successMsg . "</div>";
                    echo '</div>';
                }
                ?>

                <!-- end looping throw errors  -->
            </main>
        </div>
    </section>

<?php
}
include $tpl . 'footer.php';


ob_end_flush();

?>