<?php

class GL_Public_Shortcode
{

  public function __construct()
  {
    add_shortcode('profile_img_logged', [$this, 'profile_img']);
    add_shortcode('formulario_registro', [$this, 'mi_formulario_registro_usuario']);
    add_shortcode('register_form', [$this, 'gl_register_form_of_user']);
  }

  public function profile_img()
  {

    if (is_user_logged_in()) {
      $current_user = wp_get_current_user();
      $profile_image = get_avatar($current_user->ID, 50, '', 'Usuario anónimo', ["class" => "profile_img"]);

      return "
            <a href='/intranet'>
                $profile_image
            </a>
        ";
    } else {

      $template_not_logged = '
                <img
                    src="https://lightslategrey-goldfinch-747865.hostingersite.com/wp-content/uploads/2025/07/not-logged-user-white.webp"
                    alt="Usuario anónimo"
                    class="profile_img"
                    width="50" id="profile_img_not_user"  />
                    
                    <script>
                        const profileImg = document.getElementById("profile_img_not_user");
                        
                        profileImg.addEventListener("click", function(e) {
                            location.href = `${location.origin}/login`;
                        });
                    </script>
        ';

      return $template_not_logged;
    }
  }

  function mi_formulario_registro_usuario()
  {
    ob_start();

    if (isset($_POST['register_form_nonce']) && wp_verify_nonce($_POST['register_form_nonce'], 'register_form')) {
      $username = sanitize_user($_POST['username']);
      $email = sanitize_email($_POST['email']);
      $password = $_POST['password'];

      $errors = [];

      if (empty($username) || empty($email) || empty($password)) {
        $errors[] = 'Todos los campos son obligatorios.';
      }

      if (!is_email($email)) {
        $errors[] = 'El correo electrónico no es válido.';
      }

      if (username_exists($username)) {
        $errors[] = 'El nombre de usuario ya existe.';
      }

      if (email_exists($email)) {
        $errors[] = 'El correo electrónico ya está registrado.';
      }

      if (empty($errors)) {
        $user_id = wp_create_user($username, $password, $email);
        $login_url = wp_login_url();
        if (!is_wp_error($user_id)) {
          wp_new_user_notification($user_id);
          echo '<p class="mensaje-exito">¡Registro exitoso! Puedes iniciar sesión <a href="' . $login_url . '">aquí</a>.</p>';
          echo '<script> setTimeout( function() { location.href = `${location.origin}/login`; console.log(' . esc_html($login_url) . ') } ) </script>';

        } else {
          $errors[] = 'Error al crear el usuario.';
        }
      }

      if (!empty($errors)) {
        echo '<div class="errores-registro">';
        foreach ($errors as $error) {
          echo '<p>' . esc_html($error) . '</p>';
        }
        echo '</div>';
      }
    }

    ?>

    <form method="post" class="register-form">
      <div>
        <label for="username">Nombre de usuario</label><br>
        <input type="text" name="username" id="username" required>
      </div>
      <div>
        <label for="email">Correo electrónico</label><br>
        <input type="email" name="email" id="email" required>
      </div>
      <div>
        <label for="password">Contraseña</label><br>
        <input type="password" name="password" id="password" required>
      </div>
      <?php wp_nonce_field('register_form', 'register_form_nonce'); ?>
      <div>
        <button type="submit">Registrarse</button>
      </div>
    </form>

    <style>
      .register-form {
        max-width: 400px;
        margin: 20px 0;
      }

      .register-form input {
        width: 100%;
        padding: 8px;
        margin: 5px 0;
      }

      .register-form button {
        padding: 10px 20px;
        background: #0073aa;
        color: white;
        border: none;
        cursor: pointer;
      }

      .register-form button:hover {
        background: #005f8d;
      }

      .errores-registro>div {
        color: red;
        margin: 5px 0;
      }

      .mensaje-exito {
        color: green;
        margin: 10px 0;
      }
    </style>

    <?php
    return ob_get_clean();
  }

  public function gl_register_form_of_user()
  {
    ob_start();

    if (isset($_POST['user_register_nonce']) && wp_verify_nonce($_POST['user_register_nonce'], 'la_velada_2025')) {
      $username = sanitize_user($_POST['username']);
      $email = sanitize_email($_POST['email']);
      $password = $_POST['password'];

      $errors = [];

      if (empty($username) || empty($email) || empty($password)) {
        $errors[] = 'Todos los campos son obligatorios.';
      }

      if (!is_email($email)) {
        $errors[] = 'El correo electrónico no es válido.';
      }

      if (username_exists($username)) {
        $errors[] = 'El nombre de usuario ya existe.';
      }

      if (email_exists($email)) {
        $errors[] = 'El correo electrónico ya está registrado.';
      }

      if (empty($errors)) {
        $user_id = wp_create_user($username, $password, $email);
        if (!is_wp_error($user_id)) {
          wp_new_user_notification($user_id);
          echo '<p class="mensaje-exito">¡Registro exitoso! Puedes iniciar sesión <a href="' . wp_login_url() . '">aquí</a>.</p>';
        } else {
          $errors[] = 'Error al crear el usuario.';
        }
      }

      if (!empty($errors)) {
        echo '<div class="errores-registro">';
        foreach ($errors as $error) {
          echo '<p>' . esc_html($error) . '</p>';
        }
        echo '</div>';
      }
    }

    ?>
    <form method="post" class="register-form">
      <div>
        <label for="username">Nombre de usuario</label><br>
        <input type="text" name="username" id="username" required>
      </div>
      <div>
        <label for="email">Correo electrónico</label><br>
        <input type="email" name="email" id="email" required>
      </div>
      <div>
        <label for="password">Contraseña</label><br>
        <input type="password" name="password" id="password" required>
      </div>
      <?php wp_nonce_field('la_velada_2025', 'user_register_nonce'); ?>
      <div>
        <button type="submit">Registrarse</button>
      </div>
    </form>
      <?php
      return ob_get_clean();
  }
}