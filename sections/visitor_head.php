<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="keywords" content="<?= htmlspecialchars($data_utilities["keyword"] ?? "") ?>">
  <meta name="description" content="<?= htmlspecialchars($data_utilities["description"] ?? ("Website resmi " . $name_website)) ?>">
  <meta name="author" content="<?= htmlspecialchars($data_utilities["author"] ?? "") ?>">
  <link rel="icon" href="<?= $baseURL ?>assets/img/<?= htmlspecialchars(!empty($data_utilities["logo"]) ? $data_utilities["logo"] : "logo.png") ?>" type="image/png">
  <title><?= htmlspecialchars(!empty($data_utilities["name_web"]) ? $data_utilities["name_web"] : $name_website) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            kolbe: {
              navy: "#10233f",
              blue: "#1f5da8",
              gold: "#d9a441",
              cream: "#f8f3e7"
            }
          },
          fontFamily: {
            sans: ["Inter", "ui-sans-serif", "system-ui", "sans-serif"],
            serif: ["Georgia", "Cambria", "serif"]
          },
          boxShadow: {
            soft: "0 18px 60px rgba(16, 35, 63, 0.12)"
          }
        }
      }
    }
  </script>
  <style>
    body {
      overflow-x: hidden;
    }

    .faith-pattern {
      background-image:
        linear-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, .08) 1px, transparent 1px);
      background-size: 36px 36px;
    }

    .nav-group:hover .nav-dropdown,
    .nav-group:focus-within .nav-dropdown {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }
  </style>
</head>
