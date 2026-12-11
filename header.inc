<?php
/*
filename: header.inc
authors: Manahil Baig (first version)
         Mubashir Khan (final version and links)
created: 06/12/2026
last modified: 11/12/2026
description: Shared header and navigation included on every page.

Acknowledgement
Claude (Anthropic) and ChatGPT (OpenAI) were used for coding help, debugging
and testing of this file. The code was checked and tested by Mubashir.
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Souqi recruitment website">
    <meta name="author" content="SOUQI Group G05">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <link rel="icon" type="image/png" href="images/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=DM+Sans:wght@400;500;700&family=Marcellus&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="styles/styles.css">

    <?php if (!empty($page_css)) { ?>
        <link rel="stylesheet" href="styles/<?php echo htmlspecialchars($page_css); ?>">
    <?php } ?>

    <?php if (!empty($extra_css)) { ?>
        <link rel="stylesheet" href="styles/<?php echo htmlspecialchars($extra_css); ?>">
    <?php } ?>
</head>

<body id="top">
    <a class="skip-link" href="#main">Skip to main content</a>

    <header class="site-header">
        <div class="wrap header-inner">

            <a class="brand" href="index.php" aria-label="Souqi, home">
                <img class="brand-mark" src="images/logo-mark.png" width="34" height="38" alt="">
                <span class="brand-name">SOUQI</span>
            </a>

            <nav class="site-nav" aria-label="Main navigation">

                <a href="index.php" <?php if (basename($_SERVER["PHP_SELF"]) == "index.php") echo 'aria-current="page"'; ?>>Home</a>

                <a href="jobs.php" <?php if (basename($_SERVER["PHP_SELF"]) == "jobs.php" || basename($_SERVER["PHP_SELF"]) == "search.php") echo 'aria-current="page"'; ?>>Jobs</a>

                <a href="about.php" <?php if (basename($_SERVER["PHP_SELF"]) == "about.php") echo 'aria-current="page"'; ?>>About</a>

                <a class="nav-cta" href="apply.php" <?php if (basename($_SERVER["PHP_SELF"]) == "apply.php") echo 'aria-current="page"'; ?>>Apply <span aria-hidden="true">&rarr;</span></a>

            </nav>
        </div>
    </header>
