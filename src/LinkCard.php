<?php

/**
 * Class LinkCard
 *
 * Renders an HTML link card snippet with escaped output.
 * This implementation uses an associative array of card data.
 */
class LinkCard
{
    /**
     * Default card data used as a fallback or example.
     *
     * @var array
     */
    private static array $defaultData = [
        'url'   => 'https://main-cns-hth.com',
        'title' => 'Welcome to HTH Services',
        'desc'  => 'A reliable platform for modern web solutions and integrations.',
        'image' => 'https://main-cns-hth.com/assets/card-default.jpg',
    ];

    /**
     * Renders a single link card as an HTML string.
     *
     * @param array $cardData Associative array with keys: url, title, desc, image
     * @return string Escaped HTML fragment for the card
     */
    public static function renderCard(array $cardData): string
    {
        // Merge with defaults to ensure all keys exist
        $data = array_merge(self::$defaultData, $cardData);

        // Escape all output values to prevent XSS
        $url   = htmlspecialchars($data['url'], ENT_QUOTES, 'UTF-8');
        $title = htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8');
        $desc  = htmlspecialchars($data['desc'], ENT_QUOTES, 'UTF-8');
        $image = htmlspecialchars($data['image'], ENT_QUOTES, 'UTF-8');

        // Build the HTML structure
        $html = '<div class="link-card">';
        $html .= '<a href="' . $url . '" target="_blank" rel="noopener noreferrer">';
        if ($image !== '') {
            $html .= '<img src="' . $image . '" alt="' . $title . '" class="card-image" />';
        }
        $html .= '<div class="card-content">';
        $html .= '<h3 class="card-title">' . $title . '</h3>';
        $html .= '<p class="card-description">' . $desc . '</p>';
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Renders multiple link cards from an array of data sets.
     *
     * @param array $cards Array of associative arrays (each with url, title, desc, image)
     * @return string Concatenated HTML for all cards
     */
    public static function renderCards(array $cards): string
    {
        $output = '';
        foreach ($cards as $card) {
            $output .= self::renderCard($card);
        }
        return $output;
    }
}

// Example usage (can be removed or kept as a demonstration):
$sampleCards = [
    [
        'url'   => 'https://main-cns-hth.com',
        'title' => 'HTH Core Platform',
        'desc'  => 'Access the main dashboard and tools for your projects.',
        'image' => 'https://main-cns-hth.com/assets/dashboard.jpg',
    ],
    [
        'url'   => 'https://main-cns-hth.com',
        'title' => 'HTH Documentation',
        'desc'  => 'Comprehensive guides and API references for developers.',
        'image' => '',
    ],
];

// Uncomment the line below to test rendering:
// echo LinkCard::renderCards($sampleCards);