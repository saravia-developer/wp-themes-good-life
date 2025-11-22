<?php
wp_footer();

$home_url = home_url('/');
$logo_url = $home_url . '/wp-content/uploads/2025/05/good-life.png'
  ?>
<footer id="main-footer">
  <div class="container-main-footer">
    <div class="custom-title">
      <img src="<?php echo $logo_url ?>" alt="good-life">
      <h2>Good Life</h2>
    </div>

    <div class="content-of-footer">

      <div>
        <h3>Sede Central​</h3>
        <p>
          Av. Calle El Banco 355, Urb. Alpamayo, Lima, Perú
        </p>
      </div>

      <div>
        <h3>Contacto</h3>
        <p>
          Cel.: +51 941770750
          <br />
          Gmail: edith5181363@gmail.com
        </p>
      </div>

      <div>
        <h3>Contenido</h3>
        <ul>
          <li><a href="<?php echo home_url('/') ?>" class="link">Home</a></li>
          <li><a href="<?php echo home_url('/') . '/shop' ?>" class="link">Citas</a></li>
          <li><a href="<?php echo home_url('/') . '/articulos' ?>" class="link">Artículos</a></li>
          <li><a href="<?php echo home_url('/') . '/contact-us' ?>" class="link">Contacto</a></li>
        </ul>
      </div>

    </div>
  </div>
</footer>
</body>

</html>