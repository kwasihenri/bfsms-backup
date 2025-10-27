<?php
/**
 * SEO Meta Tags System for Bright Future School Management System
 * Dynamic meta tags generation for better search engine optimization
 */

class SEOMeta {
    private $pageData;
    private $siteConfig;
    
    public function __construct($pageData = []) {
        $this->pageData = $pageData;
        $this->siteConfig = [
            'site_name' => 'Bright Future School Management System',
            'site_tagline' => 'Where technology meets education',
            'company' => 'BLAZONE',
            'base_url' => 'https://www.brightfuturesms.com', // Updated with actual domain
            'default_image' => 'images/bright-future-logo.png',
            'twitter_handle' => '@BrightFutureEdu',
            'facebook_app_id' => '123456789', // Update with your actual Facebook App ID
            'google_analytics' => 'GA-XXXXXXXXX', // Update with your actual GA ID
            'google_site_verification' => 'your-google-verification-code', // Update with your actual verification code
            'bing_verification' => 'your-bing-verification-code', // Update with your actual verification code
        ];
    }
    
    /**
     * Generate comprehensive meta tags for any page
     */
    public function generateMetaTags() {
        $page = $this->pageData['page'] ?? 'home';
        $title = $this->getPageTitle();
        $description = $this->getPageDescription();
        $keywords = $this->getPageKeywords();
        $canonical = $this->getCanonicalUrl();
        $image = $this->getPageImage();
        
        $metaTags = $this->getBasicMetaTags($title, $description, $keywords, $canonical, $image);
        $metaTags .= $this->getOpenGraphTags($title, $description, $image, $page);
        $metaTags .= $this->getTwitterCardTags($title, $description, $image);
        $metaTags .= $this->getStructuredData($page);
        $metaTags .= $this->getAdditionalMetaTags($page);
        
        return $metaTags;
    }
    
    /**
     * Basic HTML meta tags
     */
    private function getBasicMetaTags($title, $description, $keywords, $canonical, $image) {
        return "
        <!-- Basic Meta Tags -->
        <title>{$title}</title>
        <meta name=\"description\" content=\"{$description}\">
        <meta name=\"keywords\" content=\"{$keywords}\">
        <meta name=\"author\" content=\"{$this->siteConfig['company']}\">
        <meta name=\"robots\" content=\"index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1\">
        <meta name=\"googlebot\" content=\"index, follow\">
        <meta name=\"bingbot\" content=\"index, follow\">
        <link rel=\"canonical\" href=\"{$canonical}\">
        
        <!-- Language and Locale -->
        <meta name=\"language\" content=\"English\">
        <meta name=\"geo.region\" content=\"GH\">
        <meta name=\"geo.country\" content=\"Ghana\">
        <meta name=\"geo.placename\" content=\"Accra\">
        <meta name=\"ICBM\" content=\"5.6037, -0.1870\">
        
        <!-- Mobile and Responsive -->
        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0, maximum-scale=5.0\">
        <meta name=\"format-detection\" content=\"telephone=no\">
        <meta name=\"mobile-web-app-capable\" content=\"yes\">
        <meta name=\"apple-mobile-web-app-capable\" content=\"yes\">
        <meta name=\"apple-mobile-web-app-status-bar-style\" content=\"default\">
        
        <!-- Theme and Colors -->
        <meta name=\"theme-color\" content=\"#2563eb\">
        <meta name=\"msapplication-TileColor\" content=\"#2563eb\">
        <meta name=\"msapplication-navbutton-color\" content=\"#2563eb\">
        <meta name=\"apple-mobile-web-app-status-bar-style\" content=\"#2563eb\">
        
        <!-- Favicon and Icons -->
        <link rel=\"icon\" type=\"image/x-icon\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"icon\" type=\"image/png\" sizes=\"32x32\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"icon\" type=\"image/png\" sizes=\"16x16\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"apple-touch-icon\" sizes=\"180x180\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"apple-touch-icon\" sizes=\"152x152\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"apple-touch-icon\" sizes=\"120x120\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"apple-touch-icon\" sizes=\"76x76\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"icon\" type=\"image/png\" sizes=\"192x192\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"icon\" type=\"image/png\" sizes=\"512x512\" href=\"{$this->siteConfig['base_url']}/{$this->siteConfig['default_image']}\">
        <link rel=\"manifest\" href=\"{$this->siteConfig['base_url']}/manifest.json\">
        
        <!-- Verification Tags -->
        <meta name=\"google-site-verification\" content=\"{$this->siteConfig['google_site_verification']}\">
        <meta name=\"msvalidate.01\" content=\"{$this->siteConfig['bing_verification']}\">
        ";
    }
    
    /**
     * Open Graph meta tags for social media
     */
    private function getOpenGraphTags($title, $description, $image, $page) {
        $type = $this->getPageType($page);
        $url = $this->getCanonicalUrl();
        
        return "
        <!-- Open Graph Meta Tags -->
        <meta property=\"og:type\" content=\"{$type}\">
        <meta property=\"og:title\" content=\"{$title}\">
        <meta property=\"og:description\" content=\"{$description}\">
        <meta property=\"og:url\" content=\"{$url}\">
        <meta property=\"og:site_name\" content=\"{$this->siteConfig['site_name']}\">
        <meta property=\"og:image\" content=\"{$image}\">
        <meta property=\"og:image:width\" content=\"1200\">
        <meta property=\"og:image:height\" content=\"630\">
        <meta property=\"og:image:alt\" content=\"{$title}\">
        <meta property=\"og:locale\" content=\"en_US\">
        <meta property=\"og:updated_time\" content=\"" . date('c') . "\">
        
        <!-- Facebook Specific -->
        <meta property=\"fb:app_id\" content=\"{$this->siteConfig['facebook_app_id']}\">
        <meta property=\"article:author\" content=\"{$this->siteConfig['company']}\">
        <meta property=\"article:publisher\" content=\"{$this->siteConfig['company']}\">
        ";
    }
    
    /**
     * Twitter Card meta tags
     */
    private function getTwitterCardTags($title, $description, $image) {
        return "
        <!-- Twitter Card Meta Tags -->
        <meta name=\"twitter:card\" content=\"summary_large_image\">
        <meta name=\"twitter:site\" content=\"{$this->siteConfig['twitter_handle']}\">
        <meta name=\"twitter:creator\" content=\"{$this->siteConfig['twitter_handle']}\">
        <meta name=\"twitter:title\" content=\"{$title}\">
        <meta name=\"twitter:description\" content=\"{$description}\">
        <meta name=\"twitter:image\" content=\"{$image}\">
        <meta name=\"twitter:image:alt\" content=\"{$title}\">
        ";
    }
    
    /**
     * JSON-LD Structured Data
     */
    private function getStructuredData($page) {
        $structuredData = $this->getOrganizationSchema();
        
        if ($page === 'home') {
            $structuredData .= $this->getWebSiteSchema();
        } elseif ($page === 'contact') {
            $structuredData .= $this->getContactPageSchema();
        } elseif ($page === 'about') {
            $structuredData .= $this->getAboutPageSchema();
        }
        
        return "
        <!-- JSON-LD Structured Data -->
        <script type=\"application/ld+json\">
        {$structuredData}
        </script>
        ";
    }
    
    /**
     * Additional meta tags for specific functionality
     */
    private function getAdditionalMetaTags($page) {
        $additional = "
        <!-- Additional Meta Tags -->
        <meta name=\"referrer\" content=\"strict-origin-when-cross-origin\">
        <meta name=\"rating\" content=\"general\">
        <meta name=\"distribution\" content=\"global\">
        <meta name=\"revisit-after\" content=\"7 days\">
        <meta name=\"expires\" content=\"never\">
        <meta name=\"cache-control\" content=\"public\">
        ";
        
        if ($page === 'home') {
            $additional .= "
            <!-- Homepage Specific -->
            <meta name=\"google-site-verification\" content=\"{$this->siteConfig['google_site_verification']}\">
            <link rel=\"alternate\" hreflang=\"en\" href=\"{$this->siteConfig['base_url']}\">
            ";
        }
        
        return $additional;
    }
    
    /**
     * Get page-specific title
     */
    private function getPageTitle() {
        $page = $this->pageData['page'] ?? 'home';
        $baseTitle = $this->siteConfig['site_name'] . ' - ' . $this->siteConfig['site_tagline'];
        
        $titles = [
            'home' => 'Bright Future School Management System - Transform Education with Technology | BLAZONE',
            'about' => 'About Bright Future - Leading School Management Software | BLAZONE',
            'features' => 'Features - Complete School Management Solution | Bright Future by BLAZONE',
            'pricing' => 'Pricing - Affordable School Management Software Plans | Bright Future',
            'contact' => 'Contact Us - Get Support for Bright Future School Management | BLAZONE',
            'login' => 'Login - Bright Future School Management System | BLAZONE',
            'privacy' => 'Privacy Policy - Bright Future School Management System | BLAZONE',
            'terms' => 'Terms of Service - Bright Future School Management System | BLAZONE',
            'support' => 'Support Center - Help for Bright Future School Management | BLAZONE'
        ];
        
        return $titles[$page] ?? $baseTitle;
    }
    
    /**
     * Get page-specific description
     */
    private function getPageDescription() {
        $page = $this->pageData['page'] ?? 'home';
        
        $descriptions = [
            'home' => 'Transform your school management with Bright Future - the comprehensive school management system by BLAZONE. Features student management, grade tracking, attendance, communication tools, and more. Perfect for African schools.',
            'about' => 'Learn about Bright Future, the leading school management software by BLAZONE. Discover our mission to transform education through technology and our commitment to empowering schools worldwide.',
            'features' => 'Explore Bright Future\'s powerful features: student management, grade tracking, attendance monitoring, communication tools, analytics, and more. Complete school management solution for modern education.',
            'pricing' => 'Choose the perfect Bright Future plan for your school. Affordable pricing with free trial available. Student management, grade tracking, and communication tools for schools of all sizes.',
            'contact' => 'Get in touch with Bright Future support team. Contact us for demos, pricing, technical support, or general inquiries. We\'re here to help transform your school management.',
            'login' => 'Access your Bright Future school management system. Login to manage students, grades, attendance, and more. Secure, reliable, and user-friendly platform.',
            'privacy' => 'Bright Future Privacy Policy - Learn how we protect your school\'s data and ensure student privacy. GDPR compliant and secure school management software.',
            'terms' => 'Terms of Service for Bright Future School Management System. Read our terms and conditions for using our comprehensive school management platform.',
            'support' => 'Get help with Bright Future school management system. Find documentation, tutorials, FAQs, and contact support for technical assistance and training.'
        ];
        
        return $descriptions[$page] ?? 'Bright Future School Management System - Where technology meets education. Comprehensive school management solution by BLAZONE.';
    }
    
    /**
     * Get page-specific keywords
     */
    private function getPageKeywords() {
        $page = $this->pageData['page'] ?? 'home';
        
        $baseKeywords = 'school management system, education technology, student management, grade tracking, attendance, school software, BLAZONE, Bright Future, African schools, education software';
        
        $pageKeywords = [
            'home' => 'school management system, education technology, student management, grade tracking, attendance, school software, BLAZONE, Bright Future, African schools, education software, school administration, teacher portal, student portal, parent portal, school management software, educational technology, school management platform',
            'about' => 'about Bright Future, school management software, education technology company, BLAZONE, school management solution, educational software, school administration, education innovation, technology in education',
            'features' => 'school management features, student management, grade tracking, attendance management, communication tools, school analytics, teacher tools, student portal, parent portal, school administration, education software features',
            'pricing' => 'school management pricing, education software cost, school management plans, affordable school software, school management subscription, education technology pricing, school software pricing',
            'contact' => 'contact Bright Future, school management support, education software help, school management demo, education technology support, school software contact',
            'login' => 'Bright Future login, school management login, education software access, school system login, student management login',
            'privacy' => 'school management privacy, education software privacy, student data protection, school data security, education privacy policy',
            'terms' => 'school management terms, education software terms, school management conditions, education technology terms',
            'support' => 'school management support, education software help, school management documentation, education technology support, school software training'
        ];
        
        return $pageKeywords[$page] ?? $baseKeywords;
    }
    
    /**
     * Get canonical URL
     */
    private function getCanonicalUrl() {
        $page = $this->pageData['page'] ?? 'home';
        $baseUrl = $this->siteConfig['base_url'];
        
        $urls = [
            'home' => $baseUrl,
            'about' => $baseUrl . '/about.php',
            'features' => $baseUrl . '/features.php',
            'pricing' => $baseUrl . '/pricing.php',
            'contact' => $baseUrl . '/contact.php',
            'login' => $baseUrl . '/login.php',
            'privacy' => $baseUrl . '/privacy.php',
            'terms' => $baseUrl . '/terms.php',
            'support' => $baseUrl . '/support.php'
        ];
        
        return $urls[$page] ?? $baseUrl;
    }
    
    /**
     * Get page image
     */
    private function getPageImage() {
        $page = $this->pageData['page'] ?? 'home';
        $baseUrl = $this->siteConfig['base_url'];
        
        $images = [
            'home' => $baseUrl . '/images/bright-future-logo.png',
            'about' => $baseUrl . '/images/bright-future-logo.png',
            'features' => $baseUrl . '/images/bright-future-logo.png',
            'pricing' => $baseUrl . '/images/bright-future-logo.png',
            'contact' => $baseUrl . '/images/bright-future-logo.png',
            'login' => $baseUrl . '/images/bright-future-logo.png',
            'privacy' => $baseUrl . '/images/bright-future-logo.png',
            'terms' => $baseUrl . '/images/bright-future-logo.png',
            'support' => $baseUrl . '/images/bright-future-logo.png'
        ];
        
        return $images[$page] ?? $baseUrl . '/' . $this->siteConfig['default_image'];
    }
    
    /**
     * Get page type for Open Graph
     */
    private function getPageType($page) {
        $types = [
            'home' => 'website',
            'about' => 'website',
            'features' => 'website',
            'pricing' => 'website',
            'contact' => 'website',
            'login' => 'website',
            'privacy' => 'article',
            'terms' => 'article',
            'support' => 'website'
        ];
        
        return $types[$page] ?? 'website';
    }
    
    /**
     * Organization Schema
     */
    private function getOrganizationSchema() {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => $this->siteConfig['company'],
            "alternateName" => "BLAZONE",
            "url" => $this->siteConfig['base_url'],
            "logo" => $this->siteConfig['base_url'] . '/' . $this->siteConfig['default_image'],
            "description" => "Leading provider of school management software solutions",
            "foundingDate" => "2020",
            "address" => [
                "@type" => "PostalAddress",
                "addressCountry" => "GH",
                "addressRegion" => "Greater Accra",
                "addressLocality" => "Accra"
            ],
            "contactPoint" => [
                "@type" => "ContactPoint",
                "telephone" => "+233-500-089-864",
                "contactType" => "customer service",
                "email" => "support@brightfuture.edu"
            ],
            "sameAs" => [
                "https://facebook.com/brightfutureedu",
                "https://twitter.com/BrightFutureEdu",
                "https://linkedin.com/company/brightfutureedu"
            ]
        ], JSON_PRETTY_PRINT);
    }
    
    /**
     * Website Schema
     */
    private function getWebSiteSchema() {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "name" => $this->siteConfig['site_name'],
            "url" => $this->siteConfig['base_url'],
            "description" => "Comprehensive school management system for modern education",
            "publisher" => [
                "@type" => "Organization",
                "name" => $this->siteConfig['company']
            ],
            "potentialAction" => [
                "@type" => "SearchAction",
                "target" => $this->siteConfig['base_url'] . "/search?q={search_term_string}",
                "query-input" => "required name=search_term_string"
            ]
        ], JSON_PRETTY_PRINT);
    }
    
    /**
     * Contact Page Schema
     */
    private function getContactPageSchema() {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "ContactPage",
            "name" => "Contact Bright Future",
            "description" => "Get in touch with our support team",
            "mainEntity" => [
                "@type" => "Organization",
                "name" => $this->siteConfig['company'],
                "contactPoint" => [
                    "@type" => "ContactPoint",
                    "telephone" => "+233-500-089-864",
                    "contactType" => "customer service",
                    "email" => "support@brightfuture.edu",
                    "availableLanguage" => "English"
                ]
            ]
        ], JSON_PRETTY_PRINT);
    }
    
    /**
     * About Page Schema
     */
    private function getAboutPageSchema() {
        return json_encode([
            "@context" => "https://schema.org",
            "@type" => "AboutPage",
            "name" => "About Bright Future",
            "description" => "Learn about our mission to transform education through technology",
            "mainEntity" => [
                "@type" => "Organization",
                "name" => $this->siteConfig['company'],
                "description" => "Leading provider of school management software solutions",
                "foundingDate" => "2020",
                "numberOfEmployees" => "50-100"
            ]
        ], JSON_PRETTY_PRINT);
    }
}

// Usage function for easy integration
function generateSEOMeta($page = 'home', $customData = []) {
    $pageData = array_merge(['page' => $page], $customData);
    $seo = new SEOMeta($pageData);
    return $seo->generateMetaTags();
}
?>
