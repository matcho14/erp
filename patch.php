<?php
$files = glob('app/Http/Controllers/*.php');
foreach($files as $file) {
    if(in_array(basename($file), ['Controller.php', 'DashboardController.php', 'AccountController.php', 'ReportController.php'])) continue;
    
    $content = file_get_contents($file);
    
    // Replace index method
    $content = preg_replace('/public function index\(\)[\s\r\n]*\{[\s\r\n]*\/\/[\s\r\n]*\}/m', "public function index()\n    {\n        return view('coming_soon');\n    }", $content);
    
    file_put_contents($file, $content);
}

// Special case for ReportController which doesn't have resource methods but has its own methods
$rc = 'app/Http/Controllers/ReportController.php';
if (file_exists($rc)) {
    $content = file_get_contents($rc);
    $content = preg_replace('/public function [a-zA-Z0-9_]+\(.*?\).*?\{[\s\r\n]*\/\/[\s\r\n]*\}/s', "public function \\1(...\$args) { return view('coming_soon'); }", $content);
    // Actually, report controller doesn't have any methods yet! I just created it with make:controller
    // Let's just add the magic __call
    $content = str_replace("class ReportController extends Controller\n{", "class ReportController extends Controller\n{\n    public function __call(\$method, \$parameters) { return view('coming_soon'); }", $content);
    file_put_contents($rc, $content);
}

echo "Done\n";
