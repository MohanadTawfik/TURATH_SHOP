/*================================
    login form
    ==================================*/

$(".form-gp input").on("focus", function () {
  $(this).parent(".form-gp").addClass("focused");
});

$("login-area form .form-gp input").on("focusout", function () {
  if ($(this).val().length === 0) {
    $(this).parent(".form-gp").removeClass("focused");
  }
});

/*==================================
  slider card
    ==================================*/
var swiper = new Swiper(".slide-content", {
  slidesPerView: 3,
  spaceBetween: 25,
  loop: false,
  centerSlide: "true",
  fade: "true",
  pagination: {
    el: ".swiper-pagination",
    clickable: true,
    dynamicBullets: true,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    0: {
      slidesPerView: 1,
    },
    520: {
      slidesPerView: 2,
    },
    950: {
      slidesPerView: 3,
    },
  },
});

/*==================================
  Get Rating Products
  ==================================*/
function getRating() {
  const starsTotal = 5;
  let products = document.querySelectorAll(".rating-item");

  products.forEach((e) => {
    // get percentage
    const starPercentage = (e.getAttribute("rating") / starsTotal) * 100;

    // Round to nearest 10
    const starPercentageRounded = `${Math.round((starPercentage / 10) * 10)}%`;
    let $star = null;
    if (e.classList.contains("panel-body") === true) {
      // set width of stars-inner to percentage
      $star = e.children[0].children[5].children[1].children[0];
    } else {
      $star = e.children[1].children[1].children[0].children[0];
    }
    if ($star) {
      $star.style.width = starPercentageRounded;
    }
  });
}

getRating();

function get_price() {
  let totalPrice = 0;
  let products = document.querySelectorAll(".card-item");
  let price_total = document.querySelector(".title-date .date .price");

  products.forEach((e) => {
    // let price = document.querySelectorAll(".price input#number");
    let price = e.getAttribute("price");
    let value = e.children[1].children[1].children[1].value;
    if (value > 0) {
      let total = price * value;
      totalPrice += total;
    }
  });

  price_total.textContent = parseInt(totalPrice);
}

if ($(".title-date .date .price").val() == "") {
  get_price();
}

/*==================================
  JQuery Functions
  ==================================*/

$(document).ready(function () {
  ("use strict");

  //live preview form
  $(".live").keyup(function () {
    if ($(this).data("class") == ".live-image") {
      $($(this).data("class")).attr(
        "src",
        "data\\uploads\\itemsPhoto\\" + $(this).val()
      );
    } else {
      $($(this).data("class")).text($(this).val());
    }
  });

  // //live preview price in user cart
  // let previous = $(".price input#number").val();
  $(".price input#number").change(function () {
    get_price();
  });

  //
  //
  /*==================================
    Preloader
    ==================================*/
  $(".preloader ").fadeOut();
});
