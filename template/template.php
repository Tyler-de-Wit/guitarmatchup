<?php
    $filePath = $_SERVER['PHP_SELF'];


    if (strpos($filePath, "index.php")) 
    {
        $h1 = 'Guitar Matchup';
        $title = 'Home';
        $description = 'We aim to help people understand guitars. We have a brands comparison, we explain the differnet types of guitars, we go over some famous guitars and we make a recommendation for you based on what music you like.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/" />';
        $skipLink = '#home-page-main';
    }
    elseif (strpos($filePath, "weekly-guitars.php")) 
    {
        $h1 = 'Guitars Of The Week';
        $title = 'Guitars Of The Week';
        $description = 'A weekly review of new or interesting guitars.';
        $canonical = '';
        $skipLink = '#weekly-guitars-main';
    }
    elseif (strpos($filePath, "guitar-brands.php")) 
    {
        $h1 = 'Guitar Brands';
        $title = 'Guitar Brands';
        $description = 'A list of all the main guitar manufacturers.';
        $canonical = '';
        $skipLink = '#guitar-brands-main';
    }
    elseif (strpos($filePath, "guitar-types.php")) 
    {
        $h1 = 'Guitar Types';
        $title = 'Guitar Types';
        $description = 'Explanation of the difference between Classical, Acoustic and Electric guitars.';
        $canonical = '';
        $skipLink = '#guitar-types-main';
    }
    elseif (strpos($filePath, "famous-guitars.php")) 
    {
        $h1 = 'Famous Guitars';
        $title = 'Famous guitars';
        $description = 'The stories of the most famous guitars to ever be played.';
        $canonical = '';
        $skipLink = '#famous-guitars-main';
    }
    elseif (strpos($filePath, "guitar-recommendations.php")) 
    {
        $h1 = 'Guitar Recommendations';
        $title = 'Guitar Recommendations';
        $description = 'Personalised guitar recommendation based on the genre of music you enjoy.';
        $canonical = '';
        $skipLink = '#guitar-recommendations-main';
    }
    elseif (strpos($filePath, "contact-us.php")) 
    {
        $h1 = 'Contact Us';
        $title = 'Contact Us';
        $description = 'Contact us form and employee information.';
        $canonical = '';
        $skipLink = '#contact-us-main';
    }
    elseif (strpos($filePath, "fender.php")) 
    {
        $h1 = 'Fender Guitars';
        $title = 'Fender';
        $description = 'Information about the guitar manufacturer Fender and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-fender-main';
    }
    elseif (strpos($filePath, "gibson.php")) 
    {
        $h1 = 'Gibson Guitars';
        $title = 'Gibson';
        $description = 'Information about the guitar manufacturer Gibson and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-gibson-main';
    }
    elseif (strpos($filePath, "ibanez.php")) 
    {
        $h1 = ' Ibanez Guitars';
        $title = 'Ibanez';
        $description = 'Information about the guitar manufacturer Ibanez and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-ibanez-main';
    }
    elseif (strpos($filePath, "jackson.php")) 
    {
        $h1 = 'Jackson Guitars';
        $title = 'Jackson';
        $description = 'Information about the guitar manufacturer Jackson and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-jackson-main';
    }
    elseif (strpos($filePath, "prs.php")) 
    {
        $h1 = 'Paul Reed Smith Guitars';
        $title = 'PRS';
        $description = 'Information about the guitar manufacturer PRS and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-prs-main';
    }
    elseif (strpos($filePath, "esp.php")) 
    {
        $h1 = 'ESP Guitars';
        $title = 'ESP';
        $description = 'Information about the guitar manufacturer ESP and a link to their website.';
        $canonical = '<link rel="canonical" href="https://guitarmatchup.com/guitar-brands.php" />';
        $skipLink = '#guitar-brands-esp-main';
    }
    elseif (strpos($filePath, "sitemap.php")) 
    {
        $h1 = 'Sitemap';
        $title = 'Sitemap';
        $description = 'Sitemap for GuitarMatchup';
        $canonical = '';
        $skipLink = '#sitemap-page-main';
    }
    elseif (strpos($filePath, "error404.php")) 
    {
        $h1 = 'Error 404';
        $title = 'Error 404';
        $description = 'Error 404 Page';
        $canonical = '';
        $skipLink = '#error404-page-main';
    }
    elseif (strpos($filePath, "code-of-ethics.php")) 
    {
        $h1 = 'Code Of Ethics';
        $title = 'Code Of Ethics';
        $description = 'The Code Of Ethics for GuitarMatchup';
        $canonical = '';
        $skipLink = '#code-of-ethics-page-main';
    }
    elseif (strpos($filePath, "privacy-policy.php")) 
    {
        $h1 = 'Privacy Policy';
        $title = 'Privacy Policy';
        $description = 'The Privacy Policy for GuitarMatchup';
        $canonical = '';
        $skipLink = '#privacy-policy-page-main';
    }
    elseif (strpos($filePath, "terms-and-conditions.php")) 
    {
        $h1 = 'Terms And Conditions';
        $title = 'Terms And Conditions';
        $description = 'The Terms And Conditions for GuitarMatchup';
        $canonical = '';
        $skipLink = '#terms-and-conditions-page-main';
    }
