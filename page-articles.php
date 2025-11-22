<?php
/**
 * Template Name: Articles
 */
get_header();

require_once GL_INCLUDES . '/gl_articles_controller.php';

$categories = ArticlesController::get_categories();
$all_articles = ArticlesController::get_filtered_articles();
?>

<div id="page-articles">

  <div class="slider">
    <h2>Artículos</h2>
  </div>

  <main>

    <form id="filterForm" class="filter-bar" onsubmit="return false" aria-label="Filtros de artículos">

      <label class="categories-filter" for="categorySelect" aria-label="Filtrar por categoría">
        <h3 class="meta" style="margin-right:8px">Categoría</h3>

        <?php
        foreach ($categories as $category):
          if ($category->slug === "uncategorized") {
            continue;
          }
          $name = ArticlesController::capitalize($category->name);
          ?>
          <div class="category-filter">
            <input 
              type="checkbox"
              value="<?php echo esc_attr($category->slug) ?>"
            />
            <span>
              <?php echo esc_html($name) ?>
            </span>
          </div>

          <?php
        endforeach;
        ?>
      </label>

    </form>

    <div class="content-articles">
      <?php
      foreach ($all_articles as $article):

        $id = $article->ID;
        $title = $article->post_title;
        $image_url = get_the_post_thumbnail_url($id, 'medium');
        $url = get_permalink($id);
        ?>
        <div class="article">

          <div class="article-image">
            <img src="<?php echo $image_url; ?>" alt="<?php echo 'image-' . $title; ?>">
          </div>

          <a href="<?php echo $url ?>" class="article-title">
            <h3><?php echo $title ?></h3>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

  </main>

</div>

<?php
get_footer();
?>