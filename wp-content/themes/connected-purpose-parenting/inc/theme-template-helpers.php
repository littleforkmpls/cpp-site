<?php

/**
 * The shared card markup (.card in theme style.css). Blocks build a clean
 * item array and call cpp_card(), so every card on the site is the same.
 *
 * @package Connected_Purpose_Parenting
 */

defined('ABSPATH') || exit;

/**
 * Output one card.
 *
 * Item keys:
 * - url:      where the card links
 * - title:    plain text
 * - image:    image HTML (from wp_get_attachment_image with class card__img), or '' for the sand box
 * - meta:     optional plain text above the title, like a date
 * - datetime: optional; when set, the meta is a <time> with this datetime
 * - layout:   optional; 'horizontal' for image beside text
 * - level:    optional heading tag for the title, h2 (default) to h4
 */
function cpp_card(array $item): void
{
    $card_level   = in_array($item['level'] ?? '', ['h2', 'h3', 'h4'], true) ? $item['level'] : 'h2';
    $card_meta    = (string) ($item['meta'] ?? '');
    $card_classes = ['card'];

    if (($item['layout'] ?? '') === 'horizontal') {
        $card_classes[] = 'card--layoutHorizontal';
    }
    ?>
    <article class="<?php echo esc_attr(implode(' ', $card_classes)); ?>">
        <a class="card__link" href="<?php echo esc_url((string) $item['url']); ?>">
            <div class="card__media"><?php echo $item['image'] ?? ''; ?></div>
            <div class="card__body">
                <?php if ($card_meta !== '' && !empty($item['datetime'])) : ?>
                    <time class="card__meta" datetime="<?php echo esc_attr((string) $item['datetime']); ?>"><?php echo esc_html($card_meta); ?></time>
                <?php elseif ($card_meta !== '') : ?>
                    <span class="card__meta"><?php echo esc_html($card_meta); ?></span>
                <?php endif; ?>
                <<?php echo $card_level; ?> class="card__title"><?php echo esc_html((string) $item['title']); ?></<?php echo $card_level; ?>>
            </div>
        </a>
    </article>
    <?php
}
