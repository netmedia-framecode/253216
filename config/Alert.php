<?php

$messageTypes = ["success", "info", "warning", "danger", "dark"];

if (!isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
  if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["time_message"]) && (time() - $_SESSION["project_sma_st_maximilianus_kolbe"]["time_message"]) > 2) {
    foreach ($messageTypes as $type) {
      if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["message_$type"])) {
        unset($_SESSION["project_sma_st_maximilianus_kolbe"]["message_$type"]);
      }
    }
    unset($_SESSION["project_sma_st_maximilianus_kolbe"]["time_message"]);
  }
} else if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
  if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["time_message"]) && (time() - $_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["time_message"]) > 2) {
    foreach ($messageTypes as $type) {
      if (isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["message_$type"])) {
        unset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["message_$type"]);
      }
    }
    unset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"]["time_message"]);
  }
}
