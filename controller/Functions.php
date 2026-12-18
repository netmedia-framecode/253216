<?php

function handle_error($errno, $errstr, $errfile, $errline)
{
  // Create error log file path based on the file where the error occurred
  $errorLog = dirname(__FILE__) . '/error_log.log'; // Error log file location within the project folder

  // Format error message with additional information
  $error_message = "[" . date("Y-m-d H:i:s") . "] Error [$errno]: $errstr in $errfile on line $errline" . PHP_EOL;

  // Attempt to open the error log file in append mode, creating it if it doesn't exist
  $file_handle = fopen($errorLog, 'a');
  if ($file_handle !== false) {
    // Write error message to the log file
    fwrite($file_handle, $error_message);
    // Close the file handle
    fclose($file_handle);
  }

  // Save error message in session
  $_SESSION['error_message'] = $error_message;

  // Redirect user back to the same page only if there is no error
  if (!isset($_SESSION['error_flag'])) {
    // Set error flag to prevent infinite redirection loop
    $_SESSION['error_flag'] = true;
    // Redirect user back to the same page
    header("Location: {$_SERVER['REQUEST_URI']}");
    exit(); // Stop further execution
  }
}

function valid($conn, $value)
{
  $valid = htmlspecialchars(addslashes(trim(mysqli_real_escape_string($conn, $value))));
  return $valid;
}

function separateAlphaNumeric($string)
{
  $alpha = "";
  $numeric = "";
  // Mengiterasi setiap karakter dalam string
  for ($i = 0; $i < strlen($string); $i++) {
    // Memeriksa apakah karakter adalah huruf
    if (ctype_alpha($string[$i])) {
      $alpha .= $string[$i];
    }
    // Memeriksa apakah karakter adalah angka
    if (ctype_digit($string[$i])) {
      $numeric .= $string[$i];
    }
  }
  // Mengembalikan array yang berisi huruf dan angka terpisah
  return array(
    "alpha" => $alpha,
    "numeric" => $numeric
  );
}

function generateToken()
{
  // Generate a random 6-digit number
  $token = mt_rand(100000, 999999);
  return $token;
}

function compressImage($source, $destination, $quality)
{
  // mendapatkan info image
  $imgInfo = getimagesize($source);
  $mime = $imgInfo['mime'];
  // membuat image baru
  switch ($mime) {
    // proses kode memilih tipe tipe image 
    case 'image/jpeg':
      $image = imagecreatefromjpeg($source);
      break;
    case 'image/png':
      $image = imagecreatefrompng($source);
      break;
    default:
      $image = imagecreatefromjpeg($source);
  }

  // Menyimpan image dengan ukuran yang baru
  imagejpeg($image, $destination, $quality);

  // Return image
  return $destination;
}

function hapusFolderRecursively($folderPath)
{
  if (is_dir($folderPath)) {
    $files = glob($folderPath . '/*');
    foreach ($files as $file) {
      is_dir($file) ? hapusFolderRecursively($file) : unlink($file);
    }
    rmdir($folderPath);
  }
}

function currentPermissionUrl()
{
  $requestUri = strtok($_SERVER['REQUEST_URI'], '?');
  $requestUri = trim($requestUri, '/');
  $viewsPosition = strpos($requestUri, 'views/');

  if ($viewsPosition !== false) {
    $requestUri = substr($requestUri, $viewsPosition + strlen('views/'));
  }

  $requestUri = preg_replace('/\.php$/', '', $requestUri);
  return trim($requestUri, '/');
}

function canAction($action, $url = null)
{
  global $conn;

  $allowedActions = ['view', 'create', 'edit', 'delete'];
  if (!in_array($action, $allowedActions)) {
    return false;
  }

  if (!isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
    return false;
  }

  $id_role = valid($conn, $_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["id_role"]);
  $role = strtolower($_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["role"]);

  if ($id_role == 1 || $role == 'administrator') {
    return true;
  }

  $url = $url ? trim($url, '/') : currentPermissionUrl();
  $url = preg_replace('/\.php$/', '', $url);

  $urlParts = explode('/', $url);
  $page = end($urlParts);
  $folder = count($urlParts) > 1 ? $urlParts[0] : '';
  $normalizedPage = preg_replace('/^(add|edit)-/', '', $page);
  $normalizedUrl = $folder ? $folder . '/' . $normalizedPage : $normalizedPage;

  $url = valid($conn, $url);
  $normalizedUrl = valid($conn, $normalizedUrl);

  $query = "SELECT p.`$action` AS allowed
    FROM permissions p
    JOIN user_sub_menu usm ON p.id_sub_menu=usm.id_sub_menu
    WHERE p.id_role='$id_role'
      AND (usm.url='$url' OR usm.url='$normalizedUrl')
    LIMIT 1";
  $result = mysqli_query($conn, $query);

  if (!$result || mysqli_num_rows($result) == 0) {
    return false;
  }

  $permission = mysqli_fetch_assoc($result);
  return $permission['allowed'] == 1;
}

if (!isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
  function register($conn, $data, $action)
  {
    if ($action == "insert") {
      $checkEmail = "SELECT * FROM users WHERE email='$data[email]'";
      $checkEmail = mysqli_query($conn, $checkEmail);
      if (mysqli_num_rows($checkEmail) > 0) {
        $message = "Maaf, email yang anda masukan sudah terdaftar.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        if ($data['password'] !== $data['re_password']) {
          $message = "Maaf, konfirmasi password yang anda masukan belum sama.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        } else {
          $password = password_hash($data['password'], PASSWORD_DEFAULT);
          $token = generateToken();
          $en_user = password_hash($token, PASSWORD_DEFAULT);
          $en_user = str_replace("$", "", $en_user);
          $en_user = str_replace("/", "", $en_user);
          $en_user = str_replace(".", "", $en_user);
          $to       = $data['email'];
          $subject  = "Account Verification - SMA ST MAXIMILIANUS KOLBE";
          $message  = "<!doctype html>
          <html>
            <head>
                <meta name='viewport' content='width=device-width'>
                <meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>
                <title>Account Verification</title>
                <style>
                    @media only screen and (max-width: 620px) {
                        table[class='body'] h1 {
                            font-size: 28px !important;
                            margin-bottom: 10px !important;}
                        table[class='body'] p,
                        table[class='body'] ul,
                        table[class='body'] ol,
                        table[class='body'] td,
                        table[class='body'] span,
                        table[class='body'] a {
                            font-size: 16px !important;}
                        table[class='body'] .wrapper,
                        table[class='body'] .article {
                            padding: 10px !important;}
                        table[class='body'] .content {
                            padding: 0 !important;}
                        table[class='body'] .container {
                            padding: 0 !important;
                            width: 100% !important;}
                        table[class='body'] .main {
                            border-left-width: 0 !important;
                            border-radius: 0 !important;
                            border-right-width: 0 !important;}
                        table[class='body'] .btn table {
                            width: 100% !important;}
                        table[class='body'] .btn a {
                            width: 100% !important;}
                        table[class='body'] .img-responsive {
                            height: auto !important;
                            max-width: 100% !important;
                            width: auto !important;}}
                    @media all {
                        .ExternalClass {
                            width: 100%;}
                        .ExternalClass,
                        .ExternalClass p,
                        .ExternalClass span,
                        .ExternalClass font,
                        .ExternalClass td,
                        .ExternalClass div {
                            line-height: 100%;}
                        .apple-link a {
                            color: inherit !important;
                            font-family: inherit !important;
                            font-size: inherit !important;
                            font-weight: inherit !important;
                            line-height: inherit !important;
                            text-decoration: none !important;
                        .btn-primary table td:hover {
                            background-color: #d5075d !important;}
                        .btn-primary a:hover {
                            background-color: #000 !important;
                            border-color: #000 !important;
                            color: #fff !important;}}
                </style>
            </head>
            <body class style='background-color: #e1e3e5; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;'>
                <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='body' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background-color: #e1e3e5; width: 100%;' width='100%' bgcolor='#e1e3e5'>
                <tr>
                    <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
                    <td class='container' style='font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; max-width: 580px; padding: 10px; width: 580px; margin: 0 auto;' width='580' valign='top'>
                    <div class='content' style='box-sizing: border-box; display: block; margin: 0 auto; max-width: 580px; padding: 10px;'>
            
                        <!-- START CENTERED WHITE CONTAINER -->
                        <table role='presentation' class='main' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background: #ffffff; border-radius: 3px; width: 100%;' width='100%'>
            
                        <!-- START MAIN CONTENT AREA -->
                        <tr>
                            <td class='wrapper' style='font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;' valign='top'>
                            <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                                <tr>
                                <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>
                                    <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Hi " . $data['name'] . ",</p>
                                    <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Selamat akun kamu sudah terdaftar, tinggal satu langkah lagi kamu sudah bisa menggunakan akun. Silakan salin kode token dibawah ini untuk memverifikasi akun kamu.</p>
                                    <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='btn btn-primary' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; box-sizing: border-box; min-width: 100%; width: 100%;' width='100%'>
                                    <tbody>
                                        <tr>
                                        <td align='left' style='font-family: sans-serif; font-size: 14px; vertical-align: top; padding-bottom: 15px;' valign='top'>
                                            <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: auto; width: auto;'>
                                            <tbody>
                                                <tr>
                                                <td style='font-family: sans-serif; font-size: 14px; vertical-align: top; background-color: #ffffff; border-radius: 5px; text-align: center; font-weight: bold;' valign='top' bgcolor='#ffffff' align='center'>" . $token . "</td>
                                                </tr>
                                            </tbody>
                                            </table>
                                        </td>
                                        </tr>
                                    </tbody>
                                    </table>
                                    <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Terima kasih telah mendaftar di SMA ST MAXIMILIANUS KOLBE.</p>
                                    <small>Peringatan! Ini adalah pesan otomatis sehingga Anda tidak dapat membalas pesan ini.</small>
                                </td>
                                </tr>
                            </table>
                            </td>
                        </tr>
            
                        <!-- END MAIN CONTENT AREA -->
                        </table>
                        
                        <!-- START FOOTER -->
                        <div class='footer' style='clear: both; margin-top: 10px; text-align: center; width: 100%;'>
                        <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                            <tr>
                            <td class='content-block' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                                <span class='apple-link' style='color: #9a9ea6; font-size: 12px; text-align: center;'>Workarea Jln. S. K. Lerik, Kota Baru, Kupang, NTT, Indonesia. (0380) 8438423</span>
                            </td>
                            </tr>
                            <tr>
                            <td class='content-block powered-by' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                                Powered by <a href='https://www.netmedia-framecode.com' style='color: #9a9ea6; font-size: 12px; text-align: center; text-decoration: none;'>Netmedia Framecode</a>.
                            </td>
                            </tr>
                        </table>
                        </div>
                        <!-- END FOOTER -->
            
                    <!-- END CENTERED WHITE CONTAINER -->
                    </div>
                    </td>
                    <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
                </tr>
                </table>
            </body>
          </html>";
          smtp_mail($to, $subject, $message, "", "", 0, 0, true);
          $_SESSION['data_auth'] = ['en_user' => $en_user];
          $sql = "INSERT INTO users(en_user,token,name,email,password) VALUES('$en_user','$token','$data[name]','$data[email]','$password')";
        }
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function re_verifikasi($conn, $data, $action)
  {
    if ($action == "update") {
      $checkEN = "SELECT * FROM users WHERE en_user='$data[en_user]'";
      $checkEN = mysqli_query($conn, $checkEN);
      if (mysqli_num_rows($checkEN) == 0) {
        $message = "Maaf, sepertinya ada kesalahan saat mendaftar.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else if (mysqli_num_rows($checkEN) > 0) {
        $row = mysqli_fetch_assoc($checkEN);
        $name = $row['name'];
        $email = $row['email'];
        $token = generateToken();
        $reen_user = password_hash($token, PASSWORD_DEFAULT);
        $reen_user = str_replace("$", "", $reen_user);
        $reen_user = str_replace("/", "", $reen_user);
        $reen_user = str_replace(".", "", $reen_user);
        $to       = $email;
        $subject  = "Account Verification - SMA ST MAXIMILIANUS KOLBE";
        $message  = "<!doctype html>
        <html>
          <head>
              <meta name='viewport' content='width=device-width'>
              <meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>
              <title>Account Verification</title>
              <style>
                  @media only screen and (max-width: 620px) {
                      table[class='body'] h1 {
                          font-size: 28px !important;
                          margin-bottom: 10px !important;}
                      table[class='body'] p,
                      table[class='body'] ul,
                      table[class='body'] ol,
                      table[class='body'] td,
                      table[class='body'] span,
                      table[class='body'] a {
                          font-size: 16px !important;}
                      table[class='body'] .wrapper,
                      table[class='body'] .article {
                          padding: 10px !important;}
                      table[class='body'] .content {
                          padding: 0 !important;}
                      table[class='body'] .container {
                          padding: 0 !important;
                          width: 100% !important;}
                      table[class='body'] .main {
                          border-left-width: 0 !important;
                          border-radius: 0 !important;
                          border-right-width: 0 !important;}
                      table[class='body'] .btn table {
                          width: 100% !important;}
                      table[class='body'] .btn a {
                          width: 100% !important;}
                      table[class='body'] .img-responsive {
                          height: auto !important;
                          max-width: 100% !important;
                          width: auto !important;}}
                  @media all {
                      .ExternalClass {
                          width: 100%;}
                      .ExternalClass,
                      .ExternalClass p,
                      .ExternalClass span,
                      .ExternalClass font,
                      .ExternalClass td,
                      .ExternalClass div {
                          line-height: 100%;}
                      .apple-link a {
                          color: inherit !important;
                          font-family: inherit !important;
                          font-size: inherit !important;
                          font-weight: inherit !important;
                          line-height: inherit !important;
                          text-decoration: none !important;
                      .btn-primary table td:hover {
                          background-color: #d5075d !important;}
                      .btn-primary a:hover {
                          background-color: #000 !important;
                          border-color: #000 !important;
                          color: #fff !important;}}
              </style>
          </head>
          <body class style='background-color: #e1e3e5; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;'>
              <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='body' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background-color: #e1e3e5; width: 100%;' width='100%' bgcolor='#e1e3e5'>
              <tr>
                  <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
                  <td class='container' style='font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; max-width: 580px; padding: 10px; width: 580px; margin: 0 auto;' width='580' valign='top'>
                  <div class='content' style='box-sizing: border-box; display: block; margin: 0 auto; max-width: 580px; padding: 10px;'>
          
                      <!-- START CENTERED WHITE CONTAINER -->
                      <table role='presentation' class='main' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background: #ffffff; border-radius: 3px; width: 100%;' width='100%'>
          
                      <!-- START MAIN CONTENT AREA -->
                      <tr>
                          <td class='wrapper' style='font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;' valign='top'>
                          <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                              <tr>
                              <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>
                                  <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Hi " . $name . ",</p>
                                  <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Selamat akun kamu sudah terdaftar, tinggal satu langkah lagi kamu sudah bisa menggunakan akun. Silakan salin kode token dibawah ini untuk memverifikasi akun kamu.</p>
                                  <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='btn btn-primary' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; box-sizing: border-box; min-width: 100%; width: 100%;' width='100%'>
                                  <tbody>
                                      <tr>
                                      <td align='left' style='font-family: sans-serif; font-size: 14px; vertical-align: top; padding-bottom: 15px;' valign='top'>
                                          <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: auto; width: auto;'>
                                          <tbody>
                                              <tr>
                                              <td style='font-family: sans-serif; font-size: 14px; vertical-align: top; background-color: #ffffff; border-radius: 5px; text-align: center; font-weight: bold;' valign='top' bgcolor='#ffffff' align='center'>" . $token . "</td>
                                              </tr>
                                          </tbody>
                                          </table>
                                      </td>
                                      </tr>
                                  </tbody>
                                  </table>
                                  <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Terima kasih telah mendaftar di SMA ST MAXIMILIANUS KOLBE.</p>
                                  <small>Peringatan! Ini adalah pesan otomatis sehingga Anda tidak dapat membalas pesan ini.</small>
                              </td>
                              </tr>
                          </table>
                          </td>
                      </tr>
          
                      <!-- END MAIN CONTENT AREA -->
                      </table>
                      
                      <!-- START FOOTER -->
                      <div class='footer' style='clear: both; margin-top: 10px; text-align: center; width: 100%;'>
                      <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                          <tr>
                          <td class='content-block' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                              <span class='apple-link' style='color: #9a9ea6; font-size: 12px; text-align: center;'>Workarea Jln. S. K. Lerik, Kota Baru, Kupang, NTT, Indonesia. (0380) 8438423</span>
                          </td>
                          </tr>
                          <tr>
                          <td class='content-block powered-by' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                              Powered by <a href='https://www.netmedia-framecode.com' style='color: #9a9ea6; font-size: 12px; text-align: center; text-decoration: none;'>Netmedia Framecode</a>.
                          </td>
                          </tr>
                      </table>
                      </div>
                      <!-- END FOOTER -->
          
                  <!-- END CENTERED WHITE CONTAINER -->
                  </div>
                  </td>
                  <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
              </tr>
              </table>
          </body>
        </html>";
        smtp_mail($to, $subject, $message, "", "", 0, 0, true);
        $_SESSION['data_auth'] = ['en_user' => $reen_user];
        $sql = "UPDATE users SET en_user='$reen_user', token='$token', updated_at=current_timestamp WHERE en_user='$data[en_user]'";
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function verifikasi($conn, $data, $action)
  {
    if ($action == "update") {
      $checkEN = "SELECT * FROM users WHERE en_user='$data[en_user]'";
      $checkEN = mysqli_query($conn, $checkEN);
      if (mysqli_num_rows($checkEN) == 0) {
        $message = "Maaf, sepertinya ada kesalahan saat mendaftar.";
        $message_type = "warning";
        alert($message, $message_type);
        return false;
      } else if (mysqli_num_rows($checkEN) > 0) {
        $row = mysqli_fetch_assoc($checkEN);
        $token_primary = $row['token'];
        $updated_at = strtotime($row['updated_at']);
        $current_time = time();
        if (($current_time - $updated_at) > (5 * 60)) {
          $message = "Maaf, waktu untuk verifikasi telah habis.";
          $message_type = "warning";
          alert($message, $message_type);
          $_SESSION["project_sma_st_maximilianus_kolbe"] = [
            "message-warning" => "Maaf, waktu untuk verifikasi telah habis.",
            "time-message" => time()
          ];
          return false;
        }
        if ($data['token'] !== $token_primary) {
          $message = "Maaf, kode token yang anda masukan masih salah.";
          $message_type = "warning";
          alert($message, $message_type);
          return false;
        }
        $sql = "UPDATE users SET id_active='1', updated_at=current_timestamp WHERE en_user='$data[en_user]'";
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function forgot_password($conn, $data, $action, $baseURL)
  {
    if ($action == "update") {
      $checkEmail = "SELECT * FROM users WHERE email='$data[email]'";
      $checkEmail = mysqli_query($conn, $checkEmail);
      if (mysqli_num_rows($checkEmail) === 0) {
        $message = "Maaf, email yang anda masukan belum terdaftar.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        $row = mysqli_fetch_assoc($checkEmail);
        $name = valid($conn, $row['name']);
        $token = generateToken();
        $en_user = password_hash($token, PASSWORD_DEFAULT);
        $en_user = str_replace("$", "", $en_user);
        $en_user = str_replace("/", "", $en_user);
        $en_user = str_replace(".", "", $en_user);
        $to       = $data['email'];
        $subject  = "Reset password - SMA ST MAXIMILIANUS KOLBE";
        $message  = "<!doctype html>
        <html>
          <head>
              <meta name='viewport' content='width=device-width'>
              <meta http-equiv='Content-Type' content='text/html; charset=UTF-8'>
              <title>Reset password</title>
              <style>
                  @media only screen and (max-width: 620px) {
                      table[class='body'] h1 {
                          font-size: 28px !important;
                          margin-bottom: 10px !important;}
                      table[class='body'] p,
                      table[class='body'] ul,
                      table[class='body'] ol,
                      table[class='body'] td,
                      table[class='body'] span,
                      table[class='body'] a {
                          font-size: 16px !important;}
                      table[class='body'] .wrapper,
                      table[class='body'] .article {
                          padding: 10px !important;}
                      table[class='body'] .content {
                          padding: 0 !important;}
                      table[class='body'] .container {
                          padding: 0 !important;
                          width: 100% !important;}
                      table[class='body'] .main {
                          border-left-width: 0 !important;
                          border-radius: 0 !important;
                          border-right-width: 0 !important;}
                      table[class='body'] .btn table {
                          width: 100% !important;}
                      table[class='body'] .btn a {
                          width: 100% !important;}
                      table[class='body'] .img-responsive {
                          height: auto !important;
                          max-width: 100% !important;
                          width: auto !important;}}
                  @media all {
                      .ExternalClass {
                          width: 100%;}
                      .ExternalClass,
                      .ExternalClass p,
                      .ExternalClass span,
                      .ExternalClass font,
                      .ExternalClass td,
                      .ExternalClass div {
                          line-height: 100%;}
                      .apple-link a {
                          color: inherit !important;
                          font-family: inherit !important;
                          font-size: inherit !important;
                          font-weight: inherit !important;
                          line-height: inherit !important;
                          text-decoration: none !important;
                      .btn-primary table td:hover {
                          background-color: #d5075d !important;}
                      .btn-primary a:hover {
                          background-color: #000 !important;
                          border-color: #000 !important;
                          color: #fff !important;}}
              </style>
          </head>
          <body class style='background-color: #e1e3e5; font-family: sans-serif; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;'>
              <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='body' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background-color: #e1e3e5; width: 100%;' width='100%' bgcolor='#e1e3e5'>
              <tr>
                  <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
                  <td class='container' style='font-family: sans-serif; font-size: 14px; vertical-align: top; display: block; max-width: 580px; padding: 10px; width: 580px; margin: 0 auto;' width='580' valign='top'>
                  <div class='content' style='box-sizing: border-box; display: block; margin: 0 auto; max-width: 580px; padding: 10px;'>
          
                      <!-- START CENTERED WHITE CONTAINER -->
                      <table role='presentation' class='main' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; background: #ffffff; border-radius: 3px; width: 100%;' width='100%'>
          
                      <!-- START MAIN CONTENT AREA -->
                      <tr>
                          <td class='wrapper' style='font-family: sans-serif; font-size: 14px; vertical-align: top; box-sizing: border-box; padding: 20px;' valign='top'>
                          <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                              <tr>
                              <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>
                                  <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Hi " . $name . ",</p>
                                  <p style='font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;'>Pesan ini secara otomatis dikirimkan kepada anda karena anda meminta untuk mereset kata sandi. Jika anda tidak sama sekali ingin mereset atau bukan anda yang ingin mereset abaikan saja. Klik tombol reset berikut untuk melanjutkan:</p>
                                  <table role='presentation' border='0' cellpadding='0' cellspacing='0' class='btn btn-primary' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; box-sizing: border-box; min-width: 100%; width: 100%;' width='100%'>
                                  <tbody>
                                      <tr>
                                      <td align='left' style='font-family: sans-serif; font-size: 14px; vertical-align: top; padding-bottom: 15px;' valign='top'>
                                          <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: auto; width: auto;'>
                                          <tbody>
                                              <tr>
                                                <td style='font-family: sans-serif; font-size: 14px; vertical-align: top; background-color: #ffffff; border-radius: 5px; text-align: center;' valign='top' bgcolor='#ffffff' align='center'>
                                                  <a href='" . $baseURL . "auth/new-password?en=" . $en_user . "' target='_blank' style='background-color: #ffffff; border: solid 1px #000; border-radius: 5px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 25px; text-decoration: none; text-transform: capitalize; border-color: #000; color: #000;'>Atur Ulang Kata Sandi</a> 
                                                </td>
                                              </tr>
                                          </tbody>
                                          </table>
                                      </td>
                                      </tr>
                                  </tbody>
                                  </table>
                                  <small>Peringatan! Ini adalah pesan otomatis sehingga Anda tidak dapat membalas pesan ini.</small>
                              </td>
                              </tr>
                          </table>
                          </td>
                      </tr>
          
                      <!-- END MAIN CONTENT AREA -->
                      </table>
                      
                      <!-- START FOOTER -->
                      <div class='footer' style='clear: both; margin-top: 10px; text-align: center; width: 100%;'>
                      <table role='presentation' border='0' cellpadding='0' cellspacing='0' style='border-collapse: separate; mso-table-lspace: 0pt; mso-table-rspace: 0pt; min-width: 100%; width: 100%;' width='100%'>
                          <tr>
                          <td class='content-block' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                              <span class='apple-link' style='color: #9a9ea6; font-size: 12px; text-align: center;'>Workarea Jln. S. K. Lerik, Kota Baru, Kupang, NTT, Indonesia. (0380) 8438423</span>
                          </td>
                          </tr>
                          <tr>
                          <td class='content-block powered-by' style='font-family: sans-serif; vertical-align: top; padding-bottom: 10px; padding-top: 10px; color: #9a9ea6; font-size: 12px; text-align: center;' valign='top' align='center'>
                              Powered by <a href='https://www.netmedia-framecode.com' style='color: #9a9ea6; font-size: 12px; text-align: center; text-decoration: none;'>Netmedia Framecode</a>.
                          </td>
                          </tr>
                      </table>
                      </div>
                      <!-- END FOOTER -->
          
                  <!-- END CENTERED WHITE CONTAINER -->
                  </div>
                  </td>
                  <td style='font-family: sans-serif; font-size: 14px; vertical-align: top;' valign='top'>&nbsp;</td>
              </tr>
              </table>
          </body>
        </html>";
        smtp_mail($to, $subject, $message, "", "", 0, 0, true);
        $sql = "UPDATE users SET en_user='$en_user', token='$token', updated_at=current_timestamp WHERE email='$data[email]'";
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function new_password($conn, $data, $action)
  {
    if ($action == "update") {
      $lenght = strlen($data['password']);
      if ($lenght < 8) {
        $message = "Maaf, password yang anda masukan harus 8 digit atau lebih.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else if ($data['password'] !== $data['re_password']) {
        $message = "Maaf, konfirmasi password yang anda masukan belum sama.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password='$password' WHERE email='$data[email]'";
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function login($conn, $data)
  {
    // check account
    $checkAccount = mysqli_query($conn, "SELECT * FROM users JOIN user_role ON users.id_role=user_role.id_role WHERE users.email='$data[email]'");
    if (mysqli_num_rows($checkAccount) == 0) {
      $message = "Maaf, akun yang anda masukan belum terdaftar.";
      $message_type = "danger";
      alert($message, $message_type);
      return false;
    } else if (mysqli_num_rows($checkAccount) > 0) {
      $row = mysqli_fetch_assoc($checkAccount);
      if (password_verify($data['password'], $row["password"])) {
        $_SESSION["project_sma_st_maximilianus_kolbe"]["users"] = [
          "id" => $row["id_user"],
          "id_role" => $row["id_role"],
          "role" => $row["role"],
          "email" => $row["email"],
          "name" => $row["name"],
          "image" => $row["image"]
        ];
        return mysqli_affected_rows($conn);
      } else {
        $message = "Maaf, kata sandi yang anda masukan salah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }
    }
  }
}

if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {

  function profil($conn, $data, $action, $id_user)
  {
    if ($action == "update") {
      $path = "../assets/img/profil/";
      if (!empty($_FILES['image']["name"])) {
        $fileName = basename($_FILES["image"]["name"]);
        $fileName = str_replace(" ", "-", $fileName);
        $fileName_encrypt = crc32($fileName);
        $ekstensiGambar = explode('.', $fileName);
        $ekstensiGambar = strtolower(end($ekstensiGambar));
        $imageUploadPath = $path . $fileName_encrypt . "." . $ekstensiGambar;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
        $allowTypes = array('jpg', 'png', 'jpeg');
        if (in_array($fileType, $allowTypes)) {
          $imageTemp = $_FILES["image"]["tmp_name"];
          compressImage($imageTemp, $imageUploadPath, 75);
          $image = $fileName_encrypt . "." . $ekstensiGambar;
        } else {
          $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      if (!empty($_FILES['image']["name"])) {
        $unwanted_characters = "../assets/img/profil/";
        $remove_image = str_replace($unwanted_characters, "", $data['imageOld']);
        if ($remove_image != "default.svg") {
          unlink($path . $remove_image);
        }
      } else if (empty($_FILE['image']["name"])) {
        $image = $data['imageOld'];
      }
      if (!empty($data['password'])) {
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET name='$data[name]', image='$image', password='$password' WHERE id_user='$id_user'";
      } else {
        $sql = "UPDATE users SET name='$data[name]', image='$image' WHERE id_user='$id_user'";
      }
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function setting($conn, $data, $action)
  {

    if ($action == "update") {
      $path = "../assets/img/auth/";
      if (!empty($_FILES['image']["name"])) {
        $fileName = basename($_FILES["image"]["name"]);
        $fileName = str_replace(" ", "-", $fileName);
        $fileName_encrypt = crc32($fileName);
        $ekstensiGambar = explode('.', $fileName);
        $ekstensiGambar = strtolower(end($ekstensiGambar));
        $imageUploadPath = $path . $fileName_encrypt . "." . $ekstensiGambar;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
        $allowTypes = array('jpg', 'png', 'jpeg');
        if (in_array($fileType, $allowTypes)) {
          $imageTemp = $_FILES["image"]["tmp_name"];
          move_uploaded_file($imageTemp, $imageUploadPath);
          $image = $fileName_encrypt . "." . $ekstensiGambar;
        } else {
          $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      if (!empty($_FILES['image']["name"])) {
        $unwanted_characters = "../assets/img/auth/";
        $remove_image = str_replace($unwanted_characters, "", $data['imageOld']);
        unlink($path . $remove_image);
      } else if (empty($_FILE['image']["name"])) {
        $image = $data['imageOld'];
      }
      $sql = "UPDATE auth SET image='$image', bg='$data[bg]', model='$data[model]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function utilities($conn, $data, $action)
  {

    if ($action == "update") {
      $path = "../assets/img/";
      if (!empty($_FILES['logo']["name"])) {
        $fileName = basename($_FILES["logo"]["name"]);
        $fileName = str_replace(" ", "-", $fileName);
        $fileName_encrypt = crc32($fileName);
        $ekstensiGambar = explode('.', $fileName);
        $ekstensiGambar = strtolower(end($ekstensiGambar));
        $imageUploadPath = $path . $fileName_encrypt . "." . $ekstensiGambar;
        $fileType = pathinfo($imageUploadPath, PATHINFO_EXTENSION);
        $allowTypes = array('jpg', 'png', 'jpeg');
        if (in_array($fileType, $allowTypes)) {
          $imageTemp = $_FILES["logo"]["tmp_name"];
          move_uploaded_file($imageTemp, $imageUploadPath);
          $logo = $fileName_encrypt . "." . $ekstensiGambar;
        } else {
          $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      if (!empty($_FILES['logo']["name"])) {
        $unwanted_characters = "../assets/img/";
        $remove_image = str_replace($unwanted_characters, "", $data['logoOld']);
        unlink($path . $remove_image);
      } else if (empty($_FILE['logo']["name"])) {
        $logo = $data['logoOld'];
      }
      $sql = "UPDATE utilities SET logo='$logo', name_web='$data[name_web]', keyword='$data[keyword]', description='$data[description]', author='$data[author]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function users($conn, $data, $action)
  {

    if ($action == "update") {
      $sql = "UPDATE users SET id_role='$data[id_role]', id_active='$data[id_active]' WHERE id_user='$data[id_user]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function role($conn, $data, $action)
  {
    if ($action == "insert") {
      $checkRole = "SELECT * FROM user_role WHERE role LIKE '%$data[role]%'";
      $checkRole = mysqli_query($conn, $checkRole);
      if (mysqli_num_rows($checkRole) > 0) {
        $message = "Maaf, role yang anda masukan sudah ada.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        $sql = "INSERT INTO user_role(role) VALUES('$data[role]')";
      }
    }

    if ($action == "update") {
      if ($data['role'] !== $data['roleOld']) {
        $checkRole = "SELECT * FROM user_role WHERE role LIKE '%$data[role]%'";
        $checkRole = mysqli_query($conn, $checkRole);
        if (mysqli_num_rows($checkRole) > 0) {
          $message = "Maaf, role yang anda masukan sudah ada.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      $sql = "UPDATE user_role SET role='$data[role]' WHERE id_role='$data[id_role]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM user_role WHERE id_role='$data[id_role]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function menu($conn, $data, $action)
  {
    if ($action == "insert") {
      $namaFolder = strtolower($data['menu']);
      $namaFolder = str_replace(" ", "-", $namaFolder);
      $checkMenu = "SELECT * FROM user_menu WHERE menu='$data[menu]'";
      $checkMenu = mysqli_query($conn, $checkMenu);
      if (mysqli_num_rows($checkMenu) > 0) {
        $message = "Maaf, menu yang anda masukan sudah ada.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        $pathFolder = __DIR__ . '/../views/' . $namaFolder;
        if (!is_dir($pathFolder)) {
          mkdir($pathFolder, 0777, true);
          $file = fopen($pathFolder . '/redirect.php', "w");
          fwrite($file, '<?php if (!isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
            header("Location: ../../auth/");
            exit;
          }
          ');
          fclose($file);

          $file_controller = fopen("../controller/" . $namaFolder . ".php", "w");
          fwrite($file_controller, '<?php
  
          require_once("../../config/Base.php");
          require_once("../../config/Auth.php");
          require_once("../../config/Alert.php");
          require_once("../../views/' . $namaFolder . '/redirect.php");
          ');
          fclose($file_controller);
        } else {
          $message = "Folder $namaFolder sudah ada!";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
        $sql = "INSERT INTO user_menu(icon,menu) VALUES('$data[icon]','$data[menu]')";
      }
    }

    if ($action == "update") {
      $menu_baru = strtolower(str_replace(' ', '-', $data['menu']));
      $menu_lama = strtolower(str_replace(' ', '-', $data['menuOld']));
      if ($menu_baru !== $menu_lama) {
        $checkMenu = "SELECT * FROM user_menu WHERE menu='$data[menu]'";
        $checkMenu = mysqli_query($conn, $checkMenu);
        if (mysqli_num_rows($checkMenu) > 0) {
          $message = "Maaf, menu yang anda masukan sudah ada.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
        $folder_lama = __DIR__ . '/../views/' . $menu_lama;
        $folder_baru = __DIR__ . '/../views/' . $menu_baru;
        if (is_dir($folder_lama)) {
          if ($menu_baru !== $menu_lama) {
            if (rename($folder_lama, $folder_baru)) {
            } else {
              $message = "Gagal mengubah nama folder.";
              $message_type = "danger";
              alert($message, $message_type);
              return false;
            }
          }
        } else {
          $message = "Folder lama tidak ditemukan.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      $sql = "UPDATE user_menu SET icon='$data[icon]', menu='$data[menu]' WHERE id_menu='$data[id_menu]'";
    }

    if ($action == "delete") {
      $menu = strtolower(str_replace(' ', '-', $data['menu']));
      $pathFolder = __DIR__ . '/../views/' . $menu;
      unlink("../controller/" . $menu . ".php");
      hapusFolderRecursively($pathFolder);
      $sql = "DELETE FROM user_menu WHERE id_menu='$data[id_menu]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function sub_menu($conn, $data, $action, $baseURL)
  {
    $url = strtolower($data['title']);
    $url = str_replace(" ", "-", $url);

    if ($action == "insert") {
      $checkSubMenu = "SELECT * FROM user_sub_menu WHERE title='$data[title]'";
      $checkSubMenu = mysqli_query($conn, $checkSubMenu);
      if (mysqli_num_rows($checkSubMenu) > 0) {
        $message = "Maaf, nama sub menu yang anda masukan sudah ada.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      } else {
        $menu = "SELECT * FROM user_menu WHERE id_menu = '$data[id_menu]'";
        $view_menu = mysqli_query($conn, $menu);
        $data_menu = mysqli_fetch_assoc($view_menu);
        $menu = strtolower($data_menu['menu']);
        $menu = str_replace(" ", "-", $menu);

        $file_views = fopen("../views/" . $menu . "/" . $url . ".php", "w");
        fwrite($file_views, '<?php require_once("../../controller/' . $menu . '.php");
        $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "' . $data['title'] . '";
        require_once("../../templates/views_top.php"); ?>

        <div class="nxl-content" style="height: 100vh;">

          <!-- [ page-header ] start -->
          <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
              <div class="page-header-title">
                <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item">' . $data['title'] . '</li>
                <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
              </ul>
            </div>
            <div class="page-header-right ms-auto">
              <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                  <a href="javascript:void(0)" class="page-header-right-close-toggle">
                    <i class="feather-arrow-left me-2"></i>
                    <span>Back</span>
                  </a>
                </div>
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                  <a href="add-' . $url . '" class="btn btn-primary">
                    <i class="feather-plus me-2"></i>
                    <span>Tambah</span>
                  </a>
                </div>
              </div>
              <div class="d-md-none d-flex align-items-center">
                <a href="javascript:void(0)" class="page-header-right-open-toggle">
                  <i class="feather-align-right fs-20"></i>
                </a>
              </div>
            </div>
          </div>
          <!-- [ page-header ] end -->

          <!-- [ Main Content ] start -->
          <div class="main-content">
          </div>
          <!-- [ Main Content ] end -->

        </div>

        <?php require_once("../../templates/views_bottom.php") ?>
        ');
        fclose($file_views);

        $file_views_add = fopen("../views/" . $menu . "/add-" . $url . ".php", "w");
        fwrite($file_views_add, '<?php require_once("../../controller/' . $menu . '.php");
        $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Tambah ' . $data['title'] . '";
        require_once("../../templates/views_top.php"); ?>

        <div class="nxl-content" style="height: 100vh;">

          <!-- [ page-header ] start -->
          <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
              <div class="page-header-title">
                <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item">' . $data['title'] . '</li>
                <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></li>
              </ul>
            </div>
          </div>
          <!-- [ page-header ] end -->

          <!-- [ Main Content ] start -->
          <div class="main-content">
          </div>
          <!-- [ Main Content ] end -->

        </div>

        <?php require_once("../../templates/views_bottom.php") ?>
        ');
        fclose($file_views_add);

        $petik = "'";
        $file_views_edit = fopen("../views/" . $menu . "/edit-" . $url . ".php", "w");
        fwrite($file_views_edit, '<?php require_once("../../controller/' . $menu . '.php");
        if(!isset($_GET["p"])){
          header("Location: menu");
          exit();
        }else{
          $id = valid($conn, $_GET["p"]); 
          $pull_data = "SELECT * FROM  WHERE  = ' . $petik . '$id' . $petik . '";
          $store_data = mysqli_query($conn, $pull_data);
          $view_data = mysqli_fetch_assoc($store_data);
        $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] = "Ubah ' . $data['title'] . '";
        require_once("../../templates/views_top.php"); ?>

        <div class="nxl-content" style="height: 100vh;">

          <!-- [ page-header ] start -->
          <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
              <div class="page-header-title">
                <h5 class="m-b-10"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"] ?></h5>
              </div>
              <ul class="breadcrumb">
                <li class="breadcrumb-item">' . $data['title'] . '</li>
                <li class="breadcrumb-item"><?= $_SESSION["project_sma_st_maximilianus_kolbe"]["name_page"].' . $petik . ' ' . $petik . '.$view_data[""]  ?></li>
              </ul>
            </div>
          </div>
          <!-- [ page-header ] end -->

          <!-- [ Main Content ] start -->
          <div class="main-content">
          </div>
          <!-- [ Main Content ] end -->

        </div>

        <?php }
        require_once("../../templates/views_bottom.php") ?>
        ');
        fclose($file_views_edit);

        $url_sub = $menu . "/" . $url;
        $sql = "INSERT INTO user_sub_menu(id_menu,id_active,title,url) VALUES('$data[id_menu]','$data[id_active]','$data[title]','$url_sub')";
      }
    }

    if ($action == "update") {
      if ($data['title'] !== $data['titleOld']) {
        $checkSubMenu = "SELECT * FROM user_sub_menu WHERE title='$data[title]'";
        $checkSubMenu = mysqli_query($conn, $checkSubMenu);
        if (mysqli_num_rows($checkSubMenu) > 0) {
          $message = "Maaf, nama sub menu yang anda masukan sudah ada.";
          $message_type = "danger";
          alert($message, $message_type);
          return false;
        }
      }
      $menu = "SELECT * FROM user_menu WHERE id_menu = '$data[id_menu]'";
      $view_menu = mysqli_query($conn, $menu);
      $data_menu = mysqli_fetch_assoc($view_menu);
      $menu = strtolower($data_menu['menu']);
      $menu = str_replace(" ", "-", $menu);
      rename($menu . '/' . $data['urlOld'] . '.php', $menu . '/' . $url . '.php');
      rename($menu . '/' . "add-" . $data['urlOld'] . '.php', $menu . '/' . "add-" . $url . '.php');
      rename($menu . '/' . "edit-" . $data['urlOld'] . '.php', $menu . '/' . "edit-" . $url . '.php');
      $sql = "UPDATE user_sub_menu SET id_menu='$data[id_menu]', id_active='$data[id_active]', title='$data[title]', url='$url' WHERE id_sub_menu='$data[id_sub_menu]'";
    }

    if ($action == "delete") {
      unlink("../views/" . $data['menu'] . "/" . $url . ".php");
      unlink("../views/" . $data['menu'] . "/" . "add-" . $url . ".php");
      unlink("../views/" . $data['menu'] . "/" . "edit-" . $url . ".php");
      $sql = "DELETE FROM user_sub_menu WHERE id_sub_menu='$data[id_sub_menu]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function role_permission($conn, $data, $action)
  {
    if ($action == "update") {
      $id_role = valid($conn, $data['id_role']);
      $affected_rows = 0;
      $reset_sql = "UPDATE permissions SET `view`=0, `create`=0, `edit`=0, `delete`=0 WHERE id_role='$id_role'";
      mysqli_query($conn, $reset_sql);
      if (isset($data['access']) && is_array($data['access'])) {
        foreach ($data['access'] as $id_sub_menu => $actions) {
          $view = isset($actions['view']) ? 1 : 0;
          $create = isset($actions['create']) ? 1 : 0;
          $edit = isset($actions['edit']) ? 1 : 0;
          $delete = isset($actions['delete']) ? 1 : 0;
          $check_sql = "SELECT id_permission FROM permissions WHERE id_role='$id_role' AND id_sub_menu='$id_sub_menu'";
          $check_query = mysqli_query($conn, $check_sql);
          if (mysqli_num_rows($check_query) > 0) {
            $update_sql = "UPDATE permissions SET `view`='$view', `create`='$create', `edit`='$edit', `delete`='$delete' 
                         WHERE id_role='$id_role' AND id_sub_menu='$id_sub_menu'";
            mysqli_query($conn, $update_sql);
            $affected_rows++;
          } else {
            $insert_sql = "INSERT INTO permissions (id_role, id_sub_menu, `view`, `create`, `edit`, `delete`) 
                         VALUES ('$id_role', '$id_sub_menu', '$view', '$create', '$edit', '$delete')";
            mysqli_query($conn, $insert_sql);
            $affected_rows++;
          }
        }
      }
      return $affected_rows > 0 ? $affected_rows : 1;
    }
    return false;
  }

  function sejarah($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/sejarah/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto = isset($data["fotoOld"]) ? $data["fotoOld"] : "";
    if (!empty($_FILES["foto"]["name"])) {
      $fileName = basename($_FILES["foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto sejarah gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["fotoOld"]) && file_exists($path . $data["fotoOld"])) {
        unlink($path . $data["fotoOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO sejarah(konten_sejarah, foto) VALUES('$data[konten_sejarah]', '$foto')";
    }

    if ($action == "update") {
      $sql = "UPDATE sejarah SET konten_sejarah='$data[konten_sejarah]', foto='$foto' WHERE id_sejarah='$data[id_sejarah]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto"]) && file_exists($path . $data["foto"])) {
        unlink($path . $data["foto"]);
      }
      $sql = "DELETE FROM sejarah WHERE id_sejarah='$data[id_sejarah]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function visi_misi($conn, $data, $action)
  {
    if ($action === "insert") {
      $statement = $conn->prepare("INSERT INTO visi_misi (teks_visi, teks_misi) VALUES (?, ?)");
      $statement->bind_param("ss", $data["teks_visi"], $data["teks_misi"]);
    } elseif ($action === "update") {
      $statement = $conn->prepare("UPDATE visi_misi SET teks_visi = ?, teks_misi = ? WHERE id_visi_misi = ?");
      $statement->bind_param("ssi", $data["teks_visi"], $data["teks_misi"], $data["id_visi_misi"]);
    } elseif ($action === "delete") {
      $statement = $conn->prepare("DELETE FROM visi_misi WHERE id_visi_misi = ?");
      $statement->bind_param("i", $data["id_visi_misi"]);
    } else {
      return 0;
    }

    $statement->execute();
    $affectedRows = $statement->affected_rows;
    $statement->close();
    return $affectedRows;
  }

  function struktur_organisasi($conn, $data, $action)
  {
    if ($action == "insert") {
      $sql = "INSERT INTO struktur_organisasi(id_guru, jabatan, urutan) VALUES('$data[id_guru]', '$data[jabatan]', '$data[urutan]')";
    }

    if ($action == "update") {
      $sql = "UPDATE struktur_organisasi SET id_guru='$data[id_guru]', jabatan='$data[jabatan]', urutan='$data[urutan]' WHERE id_struktur='$data[id_struktur]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM struktur_organisasi WHERE id_struktur='$data[id_struktur]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function fasilitas($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/fasilitas/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto = isset($data["fotoOld"]) ? $data["fotoOld"] : "";
    if (!empty($_FILES["foto"]["name"])) {
      $fileName = basename($_FILES["foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto fasilitas gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["fotoOld"]) && file_exists($path . $data["fotoOld"])) {
        unlink($path . $data["fotoOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO fasilitas(nama_fasilitas, deskripsi, foto) VALUES('$data[nama_fasilitas]', '$data[deskripsi]', '$foto')";
    }

    if ($action == "update") {
      $sql = "UPDATE fasilitas SET nama_fasilitas='$data[nama_fasilitas]', deskripsi='$data[deskripsi]', foto='$foto' WHERE id_fasilitas='$data[id_fasilitas]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto"]) && file_exists($path . $data["foto"])) {
        unlink($path . $data["foto"]);
      }
      $sql = "DELETE FROM fasilitas WHERE id_fasilitas='$data[id_fasilitas]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function data_guru($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/data-guru/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto = isset($data["fotoOld"]) ? $data["fotoOld"] : "";
    if (!empty($_FILES["foto"]["name"])) {
      $fileName = basename($_FILES["foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto guru gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["fotoOld"]) && file_exists($path . $data["fotoOld"])) {
        unlink($path . $data["fotoOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO data_guru(nama_guru, nip, foto, mata_pelajaran) VALUES('$data[nama_guru]', '$data[nip]', '$foto', '$data[mata_pelajaran]')";
    }

    if ($action == "update") {
      $sql = "UPDATE data_guru SET nama_guru='$data[nama_guru]', nip='$data[nip]', foto='$foto', mata_pelajaran='$data[mata_pelajaran]' WHERE id_guru='$data[id_guru]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto"]) && file_exists($path . $data["foto"])) {
        unlink($path . $data["foto"]);
      }
      $sql = "DELETE FROM data_guru WHERE id_guru='$data[id_guru]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function informasi_akademik($conn, $data, $action)
  {
    if ($action == "insert") {
      $sql = "INSERT INTO informasi_akademik(judul, deskripsi) VALUES('$data[judul]', '$data[deskripsi]')";
    }

    if ($action == "update") {
      $sql = "UPDATE informasi_akademik SET judul='$data[judul]', deskripsi='$data[deskripsi]' WHERE id_akademik='$data[id_akademik]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM informasi_akademik WHERE id_akademik='$data[id_akademik]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function ekstrakurikuler($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/ekstrakurikuler/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto = isset($data["fotoOld"]) ? $data["fotoOld"] : "";
    if (!empty($_FILES["foto"]["name"])) {
      $fileName = basename($_FILES["foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto ekstrakurikuler gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["fotoOld"]) && file_exists($path . $data["fotoOld"])) {
        unlink($path . $data["fotoOld"]);
      }
    }

    $id_guru = !empty($data["id_guru"]) ? "'$data[id_guru]'" : "NULL";

    if ($action == "insert") {
      $sql = "INSERT INTO ekstrakurikuler(id_guru, nama_ekstrakurikuler, deskripsi, foto, jadwal) VALUES($id_guru, '$data[nama_ekstrakurikuler]', '$data[deskripsi]', '$foto', '$data[jadwal]')";
    }

    if ($action == "update") {
      $sql = "UPDATE ekstrakurikuler SET id_guru=$id_guru, nama_ekstrakurikuler='$data[nama_ekstrakurikuler]', deskripsi='$data[deskripsi]', foto='$foto', jadwal='$data[jadwal]' WHERE id_ekstrakurikuler='$data[id_ekstrakurikuler]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto"]) && file_exists($path . $data["foto"])) {
        unlink($path . $data["foto"]);
      }
      $sql = "DELETE FROM ekstrakurikuler WHERE id_ekstrakurikuler='$data[id_ekstrakurikuler]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function prestasi_siswa($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/prestasi-siswa/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto = isset($data["fotoOld"]) ? $data["fotoOld"] : "";
    if (!empty($_FILES["foto"]["name"])) {
      $fileName = basename($_FILES["foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto prestasi siswa gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["fotoOld"]) && file_exists($path . $data["fotoOld"])) {
        unlink($path . $data["fotoOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO prestasi(nama_prestasi, nama_siswa, tahun, tingkat, foto) VALUES('$data[nama_prestasi]', '$data[nama_siswa]', '$data[tahun]', '$data[tingkat]', '$foto')";
    }

    if ($action == "update") {
      $sql = "UPDATE prestasi SET nama_prestasi='$data[nama_prestasi]', nama_siswa='$data[nama_siswa]', tahun='$data[tahun]', tingkat='$data[tingkat]', foto='$foto' WHERE id_prestasi='$data[id_prestasi]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto"]) && file_exists($path . $data["foto"])) {
        unlink($path . $data["foto"]);
      }
      $sql = "DELETE FROM prestasi WHERE id_prestasi='$data[id_prestasi]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function dokumen_akademik($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/files/dokumen-akademik/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $slug_dokumen = strtolower(trim($data["judul_dokumen"]));
    $slug_dokumen = preg_replace("/[^a-z0-9]+/", "-", $slug_dokumen);
    $slug_dokumen = trim($slug_dokumen, "-");
    $id_kategori = !empty($data["id_kategori"]) ? "'$data[id_kategori]'" : "NULL";
    $nama_file = isset($data["nama_fileOld"]) ? $data["nama_fileOld"] : "";
    $tipe_file = isset($data["tipe_fileOld"]) ? $data["tipe_fileOld"] : "";
    $ukuran_file = isset($data["ukuran_fileOld"]) ? $data["ukuran_fileOld"] : "";

    if (!empty($_FILES["nama_file"]["name"])) {
      $fileName = basename($_FILES["nama_file"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiFile = explode(".", $fileName);
      $ekstensiFile = strtolower(end($ekstensiFile));
      $fileName_encrypt = crc32($fileName . time());
      $nama_file = $fileName_encrypt . "." . $ekstensiFile;
      $fileUploadPath = $path . $nama_file;
      $allowTypes = array("pdf", "doc", "docx", "xls", "xlsx", "ppt", "pptx", "zip", "rar");

      if (!in_array($ekstensiFile, $allowTypes)) {
        $message = "Maaf, hanya file PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, ZIP, dan RAR yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["nama_file"]["tmp_name"], $fileUploadPath)) {
        $message = "Maaf, dokumen akademik gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["nama_fileOld"]) && file_exists($path . $data["nama_fileOld"])) {
        unlink($path . $data["nama_fileOld"]);
      }

      $tipe_file = strtoupper($ekstensiFile);
      $ukuran_file = round($_FILES["nama_file"]["size"] / 1024, 2) . " KB";
    }

    if ($action == "insert") {
      $sql = "INSERT INTO dokumen_akademik(id_kategori, judul_dokumen, slug_dokumen, deskripsi, nama_file, tipe_file, ukuran_file, visibilitas, status_publikasi, diunggah_oleh) VALUES($id_kategori, '$data[judul_dokumen]', '$slug_dokumen', '$data[deskripsi]', '$nama_file', '$tipe_file', '$ukuran_file', '$data[visibilitas]', '$data[status_publikasi]', '$data[diunggah_oleh]')";
    }

    if ($action == "update") {
      $sql = "UPDATE dokumen_akademik SET id_kategori=$id_kategori, judul_dokumen='$data[judul_dokumen]', slug_dokumen='$slug_dokumen', deskripsi='$data[deskripsi]', nama_file='$nama_file', tipe_file='$tipe_file', ukuran_file='$ukuran_file', visibilitas='$data[visibilitas]', status_publikasi='$data[status_publikasi]' WHERE id_dokumen='$data[id_dokumen]'";
    }

    if ($action == "delete") {
      if (!empty($data["nama_file"]) && file_exists($path . $data["nama_file"])) {
        unlink($path . $data["nama_file"]);
      }
      $sql = "DELETE FROM dokumen_akademik WHERE id_dokumen='$data[id_dokumen]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function kategori_dokumen($conn, $data, $action)
  {
    if ($action == "insert") {
      $checkKategori = "SELECT * FROM kategori_dokumen WHERE nama_kategori='$data[nama_kategori]'";
      $checkKategori = mysqli_query($conn, $checkKategori);
      if (mysqli_num_rows($checkKategori) > 0) {
        $message = "Maaf, kategori dokumen yang anda masukan sudah ada.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      $sql = "INSERT INTO kategori_dokumen(nama_kategori, deskripsi_kategori) VALUES('$data[nama_kategori]', '$data[deskripsi_kategori]')";
    }

    if ($action == "update") {
      $checkKategori = "SELECT * FROM kategori_dokumen WHERE nama_kategori='$data[nama_kategori]' AND id_kategori!='$data[id_kategori]'";
      $checkKategori = mysqli_query($conn, $checkKategori);
      if (mysqli_num_rows($checkKategori) > 0) {
        $message = "Maaf, kategori dokumen yang anda masukan sudah ada.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      $sql = "UPDATE kategori_dokumen SET nama_kategori='$data[nama_kategori]', deskripsi_kategori='$data[deskripsi_kategori]' WHERE id_kategori='$data[id_kategori]'";
    }

    if ($action == "delete") {
      $checkDokumen = "SELECT * FROM dokumen_akademik WHERE id_kategori='$data[id_kategori]'";
      $checkDokumen = mysqli_query($conn, $checkDokumen);
      if (mysqli_num_rows($checkDokumen) > 0) {
        $message = "Maaf, kategori dokumen ini masih digunakan oleh dokumen akademik.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      $sql = "DELETE FROM kategori_dokumen WHERE id_kategori='$data[id_kategori]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function berita($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/berita/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $foto_cover = isset($data["foto_coverOld"]) ? $data["foto_coverOld"] : "";
    if (!empty($_FILES["foto_cover"]["name"])) {
      $fileName = basename($_FILES["foto_cover"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $foto_cover = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $foto_cover;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["foto_cover"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, foto cover berita gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["foto_coverOld"]) && file_exists($path . $data["foto_coverOld"])) {
        unlink($path . $data["foto_coverOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO berita(id_user, judul_berita, isi_berita, foto_cover) VALUES('$data[id_user]', '$data[judul_berita]', '$data[isi_berita]', '$foto_cover')";
    }

    if ($action == "update") {
      $sql = "UPDATE berita SET judul_berita='$data[judul_berita]', isi_berita='$data[isi_berita]', foto_cover='$foto_cover' WHERE id_berita='$data[id_berita]'";
    }

    if ($action == "delete") {
      if (!empty($data["foto_cover"]) && file_exists($path . $data["foto_cover"])) {
        unlink($path . $data["foto_cover"]);
      }
      $sql = "DELETE FROM berita WHERE id_berita='$data[id_berita]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function pengumuman($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/files/pengumuman/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $file_lampiran = isset($data["file_lampiranOld"]) ? $data["file_lampiranOld"] : "";
    if (!empty($_FILES["file_lampiran"]["name"])) {
      $fileName = basename($_FILES["file_lampiran"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiFile = explode(".", $fileName);
      $ekstensiFile = strtolower(end($ekstensiFile));
      $fileName_encrypt = crc32($fileName . time());
      $file_lampiran = $fileName_encrypt . "." . $ekstensiFile;
      $fileUploadPath = $path . $file_lampiran;
      $allowTypes = array("pdf", "doc", "docx", "xls", "xlsx", "ppt", "pptx", "zip", "rar", "jpg", "jpeg", "png");

      if (!in_array($ekstensiFile, $allowTypes)) {
        $message = "Maaf, format file lampiran tidak diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["file_lampiran"]["tmp_name"], $fileUploadPath)) {
        $message = "Maaf, file lampiran pengumuman gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["file_lampiranOld"]) && file_exists($path . $data["file_lampiranOld"])) {
        unlink($path . $data["file_lampiranOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO pengumuman(id_user, judul, isi_pengumuman, file_lampiran) VALUES('$data[id_user]', '$data[judul]', '$data[isi_pengumuman]', '$file_lampiran')";
    }

    if ($action == "update") {
      $sql = "UPDATE pengumuman SET judul='$data[judul]', isi_pengumuman='$data[isi_pengumuman]', file_lampiran='$file_lampiran' WHERE id_pengumuman='$data[id_pengumuman]'";
    }

    if ($action == "delete") {
      if (!empty($data["file_lampiran"]) && file_exists($path . $data["file_lampiran"])) {
        unlink($path . $data["file_lampiran"]);
      }
      $sql = "DELETE FROM pengumuman WHERE id_pengumuman='$data[id_pengumuman]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function galeri($conn, $data, $action)
  {
    $path = __DIR__ . "/../assets/img/galeri/";
    if (!is_dir($path)) {
      mkdir($path, 0777, true);
    }

    $file_foto = isset($data["file_fotoOld"]) ? $data["file_fotoOld"] : "";
    if (!empty($_FILES["file_foto"]["name"])) {
      $fileName = basename($_FILES["file_foto"]["name"]);
      $fileName = str_replace(" ", "-", $fileName);
      $ekstensiGambar = explode(".", $fileName);
      $ekstensiGambar = strtolower(end($ekstensiGambar));
      $fileName_encrypt = crc32($fileName . time());
      $file_foto = $fileName_encrypt . "." . $ekstensiGambar;
      $imageUploadPath = $path . $file_foto;
      $allowTypes = array("jpg", "png", "jpeg");

      if (!in_array($ekstensiGambar, $allowTypes)) {
        $message = "Maaf, hanya file gambar JPG, JPEG, dan PNG yang diizinkan.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if (!move_uploaded_file($_FILES["file_foto"]["tmp_name"], $imageUploadPath)) {
        $message = "Maaf, file foto galeri gagal diunggah.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }

      if ($action == "update" && !empty($data["file_fotoOld"]) && file_exists($path . $data["file_fotoOld"])) {
        unlink($path . $data["file_fotoOld"]);
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO galeri(id_user, judul_foto, file_foto) VALUES('$data[id_user]', '$data[judul_foto]', '$file_foto')";
    }

    if ($action == "update") {
      $sql = "UPDATE galeri SET judul_foto='$data[judul_foto]', file_foto='$file_foto' WHERE id_galeri='$data[id_galeri]'";
    }

    if ($action == "delete") {
      if (!empty($data["file_foto"]) && file_exists($path . $data["file_foto"])) {
        unlink($path . $data["file_foto"]);
      }
      $sql = "DELETE FROM galeri WHERE id_galeri='$data[id_galeri]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function video_promosi($conn, $data, $action)
  {
    if ($action == "insert") {
      $sql = "INSERT INTO video_promosi(id_user, judul_video, link_video, status_publikasi) VALUES('$data[id_user]', '$data[judul_video]', '$data[link_video]', '$data[status_publikasi]')";
    }

    if ($action == "update") {
      $sql = "UPDATE video_promosi SET judul_video='$data[judul_video]', link_video='$data[link_video]', status_publikasi='$data[status_publikasi]' WHERE id_video='$data[id_video]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM video_promosi WHERE id_video='$data[id_video]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function informasi_pendaftaran($conn, $data, $action)
  {
    if ($action === "insert") {
      $statement = $conn->prepare("INSERT INTO informasi_pendaftaran (syarat_daftar, tahun_ajaran, status_buka) VALUES (?, ?, ?)");
      $statement->bind_param("sss", $data["syarat_daftar"], $data["tahun_ajaran"], $data["status_buka"]);
    } elseif ($action === "update") {
      $statement = $conn->prepare("UPDATE informasi_pendaftaran SET syarat_daftar = ?, tahun_ajaran = ?, status_buka = ? WHERE id_info_ppdb = ?");
      $statement->bind_param("sssi", $data["syarat_daftar"], $data["tahun_ajaran"], $data["status_buka"], $data["id_info_ppdb"]);
    } elseif ($action === "delete") {
      $statement = $conn->prepare("DELETE FROM informasi_pendaftaran WHERE id_info_ppdb = ?");
      $statement->bind_param("i", $data["id_info_ppdb"]);
    } else {
      return 0;
    }

    $statement->execute();
    $affectedRows = $statement->affected_rows;
    $statement->close();
    return $affectedRows;
  }

  function jadwal_ppdb($conn, $data, $action)
  {
    if ($action == "insert" || $action == "update") {
      if ($data["tanggal_selesai"] < $data["tanggal_mulai"]) {
        $message = "Maaf, tanggal selesai tidak boleh lebih awal dari tanggal mulai.";
        $message_type = "danger";
        alert($message, $message_type);
        return false;
      }
    }

    if ($action == "insert") {
      $sql = "INSERT INTO jadwal_ppdb(id_info_ppdb, nama_kegiatan, tanggal_mulai, tanggal_selesai) VALUES('$data[id_info_ppdb]', '$data[nama_kegiatan]', '$data[tanggal_mulai]', '$data[tanggal_selesai]')";
    }

    if ($action == "update") {
      $sql = "UPDATE jadwal_ppdb SET id_info_ppdb='$data[id_info_ppdb]', nama_kegiatan='$data[nama_kegiatan]', tanggal_mulai='$data[tanggal_mulai]', tanggal_selesai='$data[tanggal_selesai]' WHERE id_jadwal='$data[id_jadwal]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM jadwal_ppdb WHERE id_jadwal='$data[id_jadwal]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function alur_ppdb($conn, $data, $action)
  {
    if ($action == "insert") {
      $sql = "INSERT INTO alur_ppdb(id_info_ppdb, langkah, deskripsi, urutan) VALUES('$data[id_info_ppdb]', '$data[langkah]', '$data[deskripsi]', '$data[urutan]')";
    }

    if ($action == "update") {
      $sql = "UPDATE alur_ppdb SET id_info_ppdb='$data[id_info_ppdb]', langkah='$data[langkah]', deskripsi='$data[deskripsi]', urutan='$data[urutan]' WHERE id_alur='$data[id_alur]'";
    }

    if ($action == "delete") {
      $sql = "DELETE FROM alur_ppdb WHERE id_alur='$data[id_alur]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function kontak($conn, $data, $action)
  {
    if ($action == "delete") {
      $sql = "DELETE FROM kontak WHERE id_kontak='$data[id_kontak]'";
    }

    mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }

  function __name($conn, $data, $action)
  {
    if ($action == "insert") {
    }

    if ($action == "update") {
    }

    if ($action == "delete") {
    }

    // mysqli_query($conn, $sql);
    return mysqli_affected_rows($conn);
  }
}
