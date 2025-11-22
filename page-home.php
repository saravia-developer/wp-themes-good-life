<?php
/**
 * Template Name: Home
 */
get_header();

$home_url = home_url('/');

?>

<div id="page-home">

  <div class="slider">
    <h2>Bienestar</h2>
    <h2>Inspiración</h2>
    <h2>Innovación</h2>
  </div>

  <main>
    <p>
      <strong>Good Life</strong> es una empresa de suplementos con más de 15 años de experiencia dedicada a potenciar el
      bienestar
      integral de las personas. Nuestra trayectoria está marcada por la diligencia en cada proceso, la inspiración que
      nos mueve a innovar, la confianza construida con nuestros clientes a lo largo del tiempo y una profunda calidad
      humana en cada acción. Nos comprometemos con la salud y el desarrollo personal de quienes creen en un estilo de
      vida más pleno, saludable y consciente.

      Nos dedicamos a la excelencia en cada detalle, desde la selección de insumos de la más alta calidad hasta el
      diseño estético y funcional que enriquece tu entorno. Queremos que cada experiencia con <strong>Good Life</strong>
      sea un reflejo
      de tu compromiso con tu propio bienestar, creando momentos significativos en tu vida.
    </p>
  </main>

  <div class="container-trust-letters">

    <div class="trust-letters">
      <!-- Additional required wrapper -->
      <div class="swiper-wrapper">

        <?php
        $cards = [
          [
            'image' => $home_url . '/wp-content/uploads/2024/02/1.svg',
            'alt' => 'box',
            'title' => 'Envío gratis'
          ],
          [
            'image' => $home_url . '/wp-content/uploads/2024/02/2.svg',
            'alt' => 'security',
            'title' => 'Pago seguro'
          ],
          [
            'image' => $home_url . '/wp-content/uploads/2024/02/3.svg',
            'alt' => 'box',
            'title' => 'Soporte continuo'
          ],
          [
            'image' => $home_url . '/wp-content/uploads/2024/02/4.svg',
            'alt' => 'box',
            'title' => 'Descuentos para miembros'
          ],
        ];

        foreach ($cards as $card) {
          ?>
          <div class="swiper-slide card">
            <img src="<?php echo $card['image'] ?>" alt="<?php echo $card['alt'] ?>" />
            <span>
              <?php echo $card['title'] ?>
            </span>
          </div>
          <?php
        }
        ;
        ?>
      </div>
    </div>
  </div>

  <div class="container-values">
    <div class="values">
      <div class="swiper-wrapper">

        <?php
        $cards_of_container_values = [
          [
            'image' => $home_url . '/wp-content/uploads/2025/06/gozar.webp',
            'alt' => 'box',
            'title' => 'Gozar'
          ],
          [
            'image' => $home_url . '/wp-content/uploads/2025/06/colabora.webp',
            'alt' => 'security',
            'title' => 'Colabora'
          ],
          [
            'image' => $home_url . '/wp-content/uploads/2025/06/fortalece.webp',
            'alt' => 'box',
            'title' => 'Fortalece'
          ]
        ];

        foreach ($cards_of_container_values as $card) {
          ?>
          <div class="swiper-slide card">
            <img src="<?php echo $card['image'] ?>" alt="<?php echo $card['alt'] ?>" />
            <h3>
              <?php echo $card['title'] ?>
            </h3>
          </div>
          <?php
        }
        ;
        ?>
      </div>
    </div>
  </div>

  <div class="who-we-are">
    <h2>¿Quienes somos?</h2>
    <p>
      <strong>Good Life</strong> es una empresa multinacional especializada en la investigación, desarrollo, producción
      y
      comercialización de <strong>suplementos nutricionales y alimentos funcionales</strong>, con operaciones en:
    </p>

    <div class="world-map-main">
      <div id="list-countries">
        <ul style="padding: 0px 5px; list-style: none;">
          <li>- Estados Unidos 🇺🇸</li>
          <li>- Perú 🇵🇪</li>
          <li>- Argentina 🇦🇷</li>
          <li>- Ecuador 🇪🇨</li>
          <li>- Brasil 🇧🇷</li>
          <li>- Chile 🇨🇱</li>
          <li>- Panamá 🇵🇦</li>
          <li>- Costa Rica 🇨🇷</li>
          <li>- Uruguay 🇺🇾</li>
          <li>- Paraguay 🇵🇾</li>
          <li>- Colombia 🇨🇴</li>
          <li>- Bolivia 🇧🇴</li>
          <li>- México 🇲🇽</li>
          <li>- Canadá 🇨🇦</li>
          <li>- Costa Rica 🇨🇷</li>
        </ul>
        <ul style="padding: 0px 5px; list-style: none;">
          <li>- El Salvador 🇸🇻</li>
          <li>- Guatemala 🇬🇹</li>
          <li>- Honduras 🇭🇳</li>
          <li>- Nicaragua 🇳🇮</li>
          <li>- República Dominicana 🇩🇴</li>
          <li>- Rusia 🇷🇺</li>
          <li>- Alemania 🇩🇪</li>
          <li>- Bélgica 🇧🇪</li>
          <li>- España 🇪🇸</li>
          <li>- Francia 🇫🇷</li>
          <li>- Italia 🇮🇹</li>
          <li>- Países Bajos 🇳🇱</li>
          <li>- Portugal 🇵🇹</li>
          <li>- República de Irlanda 🇮🇪</li>
          <li>- Reino Unido 🇬🇧</li>
        </ul>
      </div>

      <div class="world-map">
        <?php echo file_get_contents(GL_PUBLIC_URI . '/assets/world-map.svg'); ?>
      </div>
    </div>
  </div>

  <div class="our-mission">
    <div class="description-our-mission">
      <p>
        Nuestra misión en <strong>Good Life</strong>
        es cambiar
        <strong>
          🩺 Salud, 😊 Bienestar, 🌿 Calidad de vida
        </strong>
        de las personas a través de suplementos nutricionales innovadores, naturales y científicamente
        respaldados, diseñados para apoyar la prevención, el equilibrio y el rendimiento físico y mental.
      </p>
      <button>
        Contactame
      </button>
    </div>

    <div class="image-our-mission">
      <img src="<?php echo $home_url . '/wp-content/uploads/2025/07/salud-y-bienestar-imagen.webp' ?>"
        alt="salud-y-bienestar-imagen" />
    </div>
  </div>

  <div class="suscription-boletin">

    <div class="image-suscription-boletin">
      <img src="<?php echo $home_url . '/wp-content/uploads/2025/07/periodico-imagen.webp' ?>"
        alt="salud-y-bienestar-imagen" />
    </div>

    <div class="description-suscription-boletin">
      <p>
        Además de nuestra línea de productos, ofrecemos un servicio exclusivo de
        <strong>
          suscripción mensual a nuestro boletín Good Life+ 📃
        </strong>
        , donde cada semana recibirás contenido seleccionado por expertos: consejos de salud, tendencias en nutrición funcional, recetas equilibradas, y avances científicos que respaldan nuestro enfoque integral del bienestar.
      </p>
      <button>
        Inscríbete
      </button>
    </div>
  </div>
</div>

<?php
get_footer();
?>