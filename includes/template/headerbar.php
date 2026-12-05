<div class="container">
  <nav class="navbar navbar-expand-lg bg-body-tertiary ">
    <div class="container-fluid">
      <a href="index.php">

        <div class="logo navbar-brand"">
        <i class=" fa-solid fa-shirt"></i>
          <img src="./layout/images/../../layout/images/favicon.webp" alt="">
        </div>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <i class=" fas fa-bars fa-lg fa-fw"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <?php if (isset($_SESSION["user_name"])) {
            $stmt = $con->prepare("SELECT * FROM users WHERE UserID = ?  LIMIT 1");
            $stmt->execute(array($_SESSION['ID']));
            $info = $stmt->fetch();
            $count = $stmt->rowCount();
            if ($count > 0) {
          ?>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class="fas fa-tasks" aria-hidden="true"></i> الأقسام </a>
                <div class="dropdown-menu">
                  <?php foreach (get_from_table("*", "categories", "", "", "ID", "ASC") as $cat) { ?>
                    <a class="dropdown-item d-flex" aria-current="page" href="items.php?category=<?php echo $cat['ID'] . '&page-name=' . str_replace(" ", "-", $cat['Name']) ?>"><?php echo $cat['Name']; ?></a>
                  <?php } ?>
                </div>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><i class="fa fa-map-marker" aria-hidden="true"></i> الخريطة</a>
                <div class="dropdown-menu ">
                  <?php foreach (get_from_table("*", "region", "", "", "RE_ID", "ASC") as $region) { ?>
                    <a class="dropdown-item d-flex " aria-current="page" href="items.php?page-id=<?php echo $region['RE_ID'] ?>"><?php echo $region['RE_NAME']; ?></a>
                  <?php } ?>
                </div>
              </li>
              <li class="nav-item">
                <div class="cart-area nav-link">
                  <a href="userCart.php">
                    <i class="fa fa-shopping-cart ">
                      <span class="translate-middle badge bg-danger ">
                        <?php
                        echo ((isset($_SESSION["user_name"])) && (!empty($_SESSION['userCart']))) ? count($_SESSION['userCart']) : "0";
                        ?>
                      </span>
                    </i>
                  </a>
                </div>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                  <!-- <div class="profile-photo">
                    <img src="data/uploads/avatars/user.ico" alt="">
                  </div> -->
                  مرحبا <strong class="primary"><?php echo $info['Username'] ?></strong>
                </a>
                <div class="dropdown-menu ">
                  <?php if ($info['GroupID'] == 1) { ?>
                    <a href="newItem.php" aria-current="page" class="dropdown-item d-flex"> <strong> <i class="fa fa-plus" aria-hidden="true"></i> إظافة منتج جديد</strong> </a>
                  <?php } ?>
                  <div class="dropdown-divider"></div>
                  <a href="logout.php" aria-current="page" class="dropdown-item d-flex"><strong> <i class="fa fa-sign-out" aria-hidden="true"></i> تسجيل الخروج</strong></a>
                </div>
              </li>

            <?php
            }
          } else { ?>
            <li class="nav-item">
              <a href="login.php?page=login" class="nav-link">
                تسجيل الدخول
              </a>
            </li>
            <li class="nav-item">
              <a href="login.php?page=signup" class="nav-link">
                إنشاء حساب
              </a>
            </li>
          <?php } ?>

        </ul>
      </div>
    </div>
  </nav>

</div>