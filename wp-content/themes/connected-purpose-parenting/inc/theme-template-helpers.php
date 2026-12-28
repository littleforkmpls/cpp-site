<?php

/**
 * Template helpers: shared markup that blocks and templates call, so the
 * same object renders the same way everywhere.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Output one card (.card in components/_card.css). Not a link on its own:
 * the caller wraps it (collection__item__link) when it should be one.
 *
 * Item keys:
 * - title:    plain text
 * - image:    image HTML (wp_get_attachment_image), or '' for the sand box
 * - meta:     optional plain text above the title, like a date
 * - datetime: optional; when set, the meta is a <time> with this datetime
 * - layout:   optional; 'horizontal' for image beside the content
 * - level:    optional heading tag for the title, h2 (default) to h4
 * - size:     optional txt preset for the title, h2 to h4 (default h3)
 */
function cpp_card(array $item): void
{
    $card_level   = in_array($item['level'] ?? '', ['h2', 'h3', 'h4'], true) ? $item['level'] : 'h2';
    $card_size    = in_array($item['size'] ?? '', ['h2', 'h3', 'h4'], true) ? $item['size'] : 'h3';
    $card_meta    = (string) ($item['meta'] ?? '');
    $card_classes = ['card'];

    if (($item['layout'] ?? '') === 'horizontal') {
        $card_classes[] = 'card--layoutHorizontal';
    }
    ?>
    <div class="<?php echo esc_attr(implode(' ', $card_classes)); ?>">
        <div class="card__media has3x2Image"><?php echo $item['image'] ?? ''; ?></div>
        <div class="card__content">
            <div class="stack stack--all--space-100">
                <?php if ($card_meta !== '') : ?>
                    <div class="stack__node">
                        <?php if (!empty($item['datetime'])) : ?>
                            <time class="txt txt--p2" datetime="<?php echo esc_attr((string) $item['datetime']); ?>"><?php echo esc_html($card_meta); ?></time>
                        <?php else : ?>
                            <span class="txt txt--p2"><?php echo esc_html($card_meta); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <div class="stack__node">
                    <<?php echo $card_level; ?> class="txt txt--<?php echo $card_size; ?> txt--onParentHover-underline"><?php echo esc_html((string) $item['title']); ?></<?php echo $card_level; ?>>
                </div>
            </div>
        </div>
    </div>
    <?php
}
