<?php

// app/Helpers/helpers.php

if (!function_exists('convertHtmlToText')) {
    function convertHtmlToText($htmlContent)
    {
        // Replace <br> or <p> tags with line breaks
        $htmlContent = preg_replace('/<br\s*\/?>/', "\n", $htmlContent);  // Replace <br> with \n
        $htmlContent = preg_replace('/<p[^>]*>/', "\n", $htmlContent);     // Replace <p> tags with \n

        // Strip all other HTML tags, keeping the line breaks
        $plainText = strip_tags($htmlContent);

        // Trim leading/trailing spaces and newlines
        return trim($plainText);
    }
}

if (!function_exists('extractBodyText')) {
    function extractBodyText($htmlContent)
    {
        // Try to extract the content within the <body> tag first
        preg_match('/<body[^>]*>(.*?)<\/body>/is', $htmlContent, $matches);

        $content = $matches[1] ?? $htmlContent; // Fallback to full HTML if no <body> tag exists

        // Replace <br> and <p> tags with new lines
        $content = preg_replace('/<br\s*\/?>/', "\n", $content);
        $content = preg_replace('/<p[^>]*>/', "\n", $content);

        // Strip all other HTML tags except line breaks
        $content = strip_tags($content);

        // Trim leading/trailing spaces and newlines
        return trim($content);
    }
}
