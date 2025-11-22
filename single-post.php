<?php
  get_header();

  $id = get_the_ID();
  $image = get_the_post_thumbnail_url($id);
  $title = get_the_title();
  $content = get_the_content();
  $date = get_the_date('j F Y');
?>
  
  <div id="single-post">
    <div class="container-image">
      <img
        src="<?php echo $image; ?>"
        alt="image-<?php echo $title ?>"
      />
    </div>

    <div class="content-post">
      <h2>
        <?php echo $title; ?>
      </h2>
      <span class="publication-date">
        Fecha de publicación: 
        <?php echo $date; ?>
      </span>
      <hr>
      <p>
        <?php echo $content; ?>
      </p>
    </div>
    <hr>

    <button class="btn-comeback-articles">
      Volver
    </button>
  </div>

<?php
  get_footer();
?>