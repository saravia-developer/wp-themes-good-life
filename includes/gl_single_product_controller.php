<?php

class GL_Single_Product_Controller
{
  public static function message_success_add_to_cart()
  {
    $message = WC()->session->get('added_to_cart_message');

    if ($message) {
      ?>
      <div class="notice-added-to-cart">
        <span class="close">X</span>
        <?php echo $message; ?>
        <button class="redirect-to-cart">
          IR AL CARRITO
        </button>
      </div>
      
      <?php

      WC()->session->set('added_to_cart_message', null);
    }
  }
}