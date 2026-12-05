 <?php if (!isset($no_head_and_nav)) {
  ?>

   <section class="features">
     <div class="container">
       <div class="features-section">
         <h4>لماذا نحن افضل خيار؟</h4>
         <div class="qualities">

           <div class="quality">
             <i class="fas fa-sort-amount-up-alt"></i>
             <h3>تشكيلة واسعة</h3>
             <p>أحدث الالبسة المتوفرة لدينا</p>
           </div>
           <div class="quality">
             <i class="fas fa-phone-square"></i>
             <h3>دعم الفني</h3>
             <p>دعم فني على مدار 24 ساعة لحل المشكلة</p>
           </div>
         </div>
       </div>
     </div>
   </section>

 <?php }
  ?>



 <script src="<?php echo $js; ?>jquery-3.6.4.min.js"></script>
 <script src="<?php echo $js; ?>bootstrap.bundle.min.js"></script>
 <script src="<?php echo $js; ?>swiper-bundle.min.js"></script>
 <script src="<?php echo $js; ?>main.js"></script>
 <script src="<?php echo $js; ?>mapdata.js"></script>
 <script src="<?php echo $js; ?>countrymap.js"></script>

 <script>
   <?php if (isset($_SESSION['user_state']) && isset($_SESSION['user_message'])) { ?>
     notify("<?php echo $_SESSION['user_state'] ?>", "<?php echo $_SESSION['user_message'] ?>");
   <?php
      unset($_SESSION['user_state']);
      unset($_SESSION['user_message']);
    } ?>
 </script>

 </body>

 </html>