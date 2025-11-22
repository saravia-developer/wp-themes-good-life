<?php

class WC_Single_Product
{

  public function message_add_to_cart($cart_item_key, $product_id, $quantity)
  {
    WC()->session->set('added_to_cart_message', sprintf(
      '¡Has agregado %s al carrito exitosamente! 🎉',
      get_the_title($product_id)
    ));
  }
}