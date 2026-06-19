<?php

/**
 * Renders an HTML link card with title, description, and link URL.
 * The output is fully escaped to prevent XSS.
 *
 * @param string $url      The target URL.
 * @param string $alt      Alternative text (used as fallback title).
 * @param string $keyword  A keyword to highlight in the card.
 * @param int    $width    Optional card width in pixels.
 * @return string          Safe HTML string.
 */
function renderLinkCard(string $url, string $alt, string $keyword, int $width = 320): string
{
    // Sanitize and escape all inputs
    $safeUrl = htmlspecialchars($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeAlt = htmlspecialchars($alt, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeKeyword = htmlspecialchars($keyword, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $safeWidth = max(180, min(600, $width)); // clamp width between 180px and 600px

    // Build a short description using keyword
    $description = sprintf(
        'Explore resources related to %s – curated for your interest.',
        $safeKeyword
    );

    // Generate a unique card ID for potential CSS hooks (optional)
    $cardId = 'link-card-' . substr(md5($url . $alt . $keyword), 0, 8);

    // Construct the HTML template
    $html = '<div class="link-card" id="' . $cardId . '" style="max-width:' . $safeWidth . 'px;">' . "\n";
    $html .= '    <div class="link-card-header">' . "\n";
    $html .= '        <span class="link-card-icon">🔗</span>' . "\n";
    $html .= '        <span class="link-card-source">' . $safeAlt . '</span>' . "\n";
    $html .= '    </div>' . "\n";
    $html .= '    <div class="link-card-body">' . "\n";
    $html .= '        <h3 class="link-card-title">' . $safeKeyword . ' – Link Preview</h3>' . "\n";
    $html .= '        <p class="link-card-description">' . htmlspecialchars($description, ENT_QUOTES | ENT_HTML5, 'UTF-8') . '</p>' . "\n";
    $html .= '    </div>' . "\n";
    $html .= '    <div class="link-card-footer">' . "\n";
    $html .= '        <a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer" class="link-card-link">' . "\n";
    $html .= '            Visit ' . $safeKeyword . ' Resources' . "\n";
    $html .= '        </a>' . "\n";
    $html .= '    </div>' . "\n";
    $html .= '</div>';

    return $html;
}

// -------------------------------------------------------------------------
// Example usage (can be removed in production)
// -------------------------------------------------------------------------
$sampleUrl = 'https://main-zjh.com';
$sampleAlt = 'Main ZJH Portal';
$sampleKeyword = '炸金花';

echo renderLinkCard($sampleUrl, $sampleAlt, $sampleKeyword);
// Output: fully escaped HTML with keyword "炸金花" and URL "https://main-zjh.com"