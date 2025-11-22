// class AddToCartWidget {
//     static interactiveButtonsMoreAndMinus() {
//         // Esperar a que el DOM esté completamente cargado
//         document.addEventListener('DOMContentLoaded', function() {
//             const moreButtons = document.querySelectorAll('.more-button-of-add-to-cart');
//             const minusButtons = document.querySelectorAll('.minus-button-of-add-to-cart');

//             moreButtons.forEach(more => {
//                 more.addEventListener('click', function(e) {
//                     e.preventDefault();
//                     const input = this.parentElement.querySelector('.input-text.qty.text');
//                     if (input) {
//                         let currentValue = parseInt(input.value) || 1;
//                         input.value = currentValue + 1;
//                         // Disparar evento change para que WooCommerce lo detecte
//                         const event = new Event('change', { bubbles: true });
//                         input.dispatchEvent(event);
//                         console.log('Valor incrementado a:', input.value);
//                     }
//                 });
//             });

//             minusButtons.forEach(minus => {
//                 minus.addEventListener('click', function(e) {
//                     e.preventDefault();
//                     const input = this.parentElement.querySelector('.input-text.qty.text');
//                     if (input) {
//                         let currentValue = parseInt(input.value) || 1;
//                         if (currentValue > 1) {
//                             input.value = currentValue - 1;
//                             // Disparar evento change para que WooCommerce lo detecte
//                             const event = new Event('change', { bubbles: true });
//                             input.dispatchEvent(event);
//                             console.log('Valor decrementado a:', input.value);
//                         }
//                     }
//                 });
//             });
//         });
//     }
// }

// // Iniciar la funcionalidad
// AddToCartWidget.interactiveButtonsMoreAndMinus();

class WC_Single_Product {
  closeMessage() {
    if (document?.querySelector("#single-product .notice-added-to-cart")) {
      const btnClose = document.querySelector(
        "#single-product .notice-added-to-cart .close"
      );
      const popupMessage = document.querySelector(
        "#single-product .notice-added-to-cart"
      );

      btnClose.addEventListener("click", function () {
        popupMessage.classList.add("no-display");
      });
    }
  }

  redirectToCart() {
    if (document?.querySelector("#single-product button.redirect-to-cart")) {
      const btnRedirect = document.querySelector(
        "#single-product button.redirect-to-cart"
      );
      btnRedirect.addEventListener("click", function () {
        window.location.href = window.location.origin + "/wordpress" + "/cart";
      });
    }
  }


}

const singleProduct = new WC_Single_Product();
window.addEventListener("DOMContentLoaded", function () {
  singleProduct.closeMessage();
  singleProduct.redirectToCart();
});
