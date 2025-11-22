<?php
get_header();

require_once GL_INCLUDES . '/gl_single_product_controller.php';
$product = wc_get_product(get_the_ID());


$id = $product->get_id();
$name = $product->get_name();
$sku = $product->get_sku();
$categories = $product->get_category_ids();
$image_id = $product->get_image_id();
$image_url = wp_get_attachment_url($image_id);
$description = $product->get_description();
$currency_code = get_woocommerce_currency();
$currency_symbol = get_woocommerce_currency_symbol();
$currency_price = $product->get_price();

?>

<div id="single-product">

  <?php
  GL_Single_Product_Controller::message_success_add_to_cart();
  ?>

  <div class="image-main">
    <img src="<?php echo $image_url; ?>" alt="image-<?php echo $name ?>">
  </div>

  <div class="content-main">
    <h2><?php echo $name; ?></h2>

    <div class="product-admin">
      <span class="price">
        S/.
        <?php
        echo $currency_price;
        ?>
      </span>
      <?php woocommerce_template_single_add_to_cart(); ?>
    </div>

    <span class="sku">
      <?php echo 'SKU: ' . $sku; ?>
    </span>

    <p><?php echo $description; ?></p>
    <button class="redirect-to-cart">
      IR AL CARRITO
    </button>
  </div>
</div>

<?php
get_footer();
?>