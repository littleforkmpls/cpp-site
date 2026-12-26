<?php

/**
 * CPP Accordion: a list of CPP Accordion Items. Each item is a native
 * <details>, so they open and close with no JS. With FAQ schema on, it
 * also outputs FAQPage JSON-LD built from the items, so the schema always
 * matches what's on the page.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

$accordion_schema = '';

if (!empty($attributes['faqSchema']) && !(defined('REST_REQUEST') && REST_REQUEST)) {
    $accordion_allowed = [
        'p'      => [],
        'ul'     => [],
        'ol'     => [],
        'li'     => [],
        'a'      => ['href' => true],
        'strong' => [],
        'em'     => [],
        'br'     => [],
    ];

    $accordion_entities = [];

    foreach ($block->inner_blocks as $accordion_item) {
        $accordion_question = trim(wp_strip_all_tags($accordion_item->attributes['title'] ?? ''));
        $accordion_answer   = '';

        foreach ($accordion_item->inner_blocks as $accordion_inner) {
            $accordion_answer .= $accordion_inner->render();
        }

        $accordion_answer = trim(wp_kses($accordion_answer, $accordion_allowed));

        if ($accordion_question === '' || $accordion_answer === '') {
            continue;
        }

        $accordion_entities[] = [
            '@type'          => 'Question',
            'name'           => $accordion_question,
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => $accordion_answer,
            ],
        ];
    }

    if ($accordion_entities) {
        $accordion_schema = wp_json_encode(
            [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => $accordion_entities,
            ],
            JSON_HEX_TAG | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );
    }
}
?>
<div <?php echo get_block_wrapper_attributes(['class' => 'accordion']); ?>>
    <?php echo $content; ?>
</div>
<?php if ($accordion_schema) : ?>
    <script type="application/ld+json"><?php echo $accordion_schema; ?></script>
<?php endif; ?>
