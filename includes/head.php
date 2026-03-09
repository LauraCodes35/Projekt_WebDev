<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title ?? 'MyShop') ?></title>

    <!-- Tailwind Config -->
    <script>
        tailwind = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Raleway', 'system-ui', 'sans-serif'],
                    },
                },
            },
        }
    </script>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optionales eigenes CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/styles.css">
</head>
<body data-page="<?= $bodyDataPage ?? '' ?>"
      data-logged-in="<?= $bodyDataLoggedIn ?? '0' ?>"
      class="min-h-screen flex flex-col">
<script>
  window.BASE_URL = "<?= BASE_URL ?>";
</script>

