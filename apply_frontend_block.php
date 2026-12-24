<?php
$dir = __DIR__ . '/app/controllers/';
$files = [
    'ProductController.php',
    'BlogController.php',
    'PageController.php',
    'CartController.php',
    'OrderController.php',
    'PrescriptionController.php',
    'TrackController.php'
];

foreach ($files as $file) {
    $path = $dir . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        
        // Check if already injected
        if (strpos($content, '$this->preventAdminAccessToFrontend();') === false) {
            // Replace parent::__construct();
            $content = str_replace(
                "parent::__construct();",
                "parent::__construct();\n        \$this->preventAdminAccessToFrontend();",
                $content
            );
            file_put_contents($path, $content);
            echo "Updated $file\n";
        } else {
            echo "Already updated $file\n";
        }
    } else {
        echo "Not found $file\n";
    }
}
?>
