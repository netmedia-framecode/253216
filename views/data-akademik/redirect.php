<?php if (!isset($_SESSION["project_sma_st_maximilianus_kolbe"]["users"])) {
            header("Location: ../../auth/");
            exit;
          }
          