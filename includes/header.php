<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Baashi Interpretation'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Professional interpretation and localization services'; ?>">
    
    <!-- Preload resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" as="style">
    <link rel="preload" href="/assets/css/header.css" as="style">
    
    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="css/header.css">
    
    <!-- Favicon -->
    <link rel="icon" href="img/logo.png" type="image/x-icon">
    
    <!-- Theme color for mobile browsers -->
    <meta name="theme-color" content="#2563eb">
</head>
<body>
    <header class="main-header">
        <div class="header-container">
            <a href="/" class="logo-link" aria-label="Baashi Interpretation Home">
                <img src="img/logo.png" alt="Baashi Interpretation" width="180" height="40" class="logo-img" loading="eager">
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="desktop-nav">
                <ul class="desktop-menu">
                    <li><a href="/" class="nav-link">Home</a></li>
                    <li><a href="about.php" class="nav-link">About</a></li>
                    <li><a href="services.php" class="nav-link">Services</a></li>
                    <li><a href="industries.php" class="nav-link">Industries</a></li>
                    <li><a href="contact.php" class="nav-link">Contact</a></li>
                </ul>
            </nav>
            
            <div class="header-actions">
                <a href="contact.php" class="header-button contact-button">
                    
                    <span class="button-text">Contact Us</span>
                </a>
                
                <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-navigation">
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                    <span class="hamburger-line"></span>
                </button>
            </div>
        </div>
    </header>
    
    <!-- Mobile Navigation -->
    <?php include 'includes/navigation.php'; ?>
    
    <!-- Load JavaScript deferred -->
    <script src="js/header.js" defer></script>