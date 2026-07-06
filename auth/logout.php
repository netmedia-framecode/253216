<?php if (!isset($_SESSION)) {
  session_start();
}
require_once("../controller/auth.php");
if (isset($_SESSION["project_sma_st_maximilianus_kolbe"])) {
  unset($_SESSION["project_sma_st_maximilianus_kolbe"]);
  header("Location: ./");
  exit();
}
