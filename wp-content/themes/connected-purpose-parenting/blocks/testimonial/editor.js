(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { RichText, useBlockProps } = blockEditor;

    // Match the cutoffs in render.php so the editor shows the same size.
    const SIZE_LARGE_MAX = 100;
    const SIZE_SMALL_MIN = 250;

    const FORMATS = ['core/bold', 'core/italic', 'core/link'];

    function testimonialClass(quote) {
        const length = (quote || '').replace(/<[^>]*>/g, '').length;

        if (length && length <= SIZE_LARGE_MAX) {
            return 'testimonial testimonial--sizeLarge';
        }

        if (length > SIZE_SMALL_MIN) {
            return 'testimonial testimonial--sizeSmall';
        }

        return 'testimonial';
    }

    blocks.registerBlockType('cpp/testimonial', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps({ className: 'testimonials__slide' });

            return el(
                'div',
                blockProps,
                el(
                    'figure',
                    { className: testimonialClass(attributes.quote) },
                    el(
                        'blockquote',
                        { className: 'testimonial__quote' },
                        el(RichText, {
                            tagName: 'p',
                            value: attributes.quote,
                            onChange: (quote) => setAttributes({ quote }),
                            placeholder: 'Quote',
                            allowedFormats: FORMATS,
                        })
                    ),
                    el(
                        'figcaption',
                        { className: 'testimonial__cite' },
                        el(RichText, {
                            tagName: 'span',
                            className: 'testimonial__name',
                            value: attributes.name,
                            onChange: (name) => setAttributes({ name }),
                            placeholder: 'Name',
                            allowedFormats: FORMATS,
                        }),
                        el(RichText, {
                            tagName: 'span',
                            className: 'testimonial__detail',
                            value: attributes.detail,
                            onChange: (detail) => setAttributes({ detail }),
                            placeholder: 'Detail (optional)',
                            allowedFormats: FORMATS,
                        })
                    )
                )
            );
        },

        // Dynamic block: render.php builds the markup, so nothing is saved.
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
