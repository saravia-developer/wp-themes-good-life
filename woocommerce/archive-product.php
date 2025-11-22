<?php
get_header();
?>

<div id="page-shop">

  <h1>Tienda</h1>

  <?php echo do_shortcode('[products limit="12" columns="3"]'); ?>

</div>

<?php
get_footer();
?>