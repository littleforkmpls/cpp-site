(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { RichText, useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;

    // Same as the plus in inc/theme-icons.php.
    const PLUS = el(
        'svg',
        {
            className: 'icon icon--plus',
            width: 16,
            height: 16,
            viewBox: '0 0 16 16',
            fill: 'none',
            stroke: 'currentColor',
            strokeWidth: 1.5,
            'aria-hidden': true,
            focusable: false,
        },
        el('path', { d: 'M2 8h12' }),
        el('path', { className: 'icon__vertical', d: 'M8 2v12' })
    );

    blocks.registerBlockType('cpp/accordion-item', {
        // In the editor every item stays open (a div, not <details>), so
        // typing a space in the title doesn't toggle it.
        edit(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps({ className: 'accordionItem' });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'accordionItem__content is-layout-flow' },
                {
                    allowedBlocks: ['core/paragraph', 'core/list'],
                    template: [['core/paragraph', { placeholder: 'Content' }]],
                }
            );

            return el(
                'div',
                blockProps,
                el(
                    'div',
                    { className: 'accordionItem__title' },
                    el(RichText, {
                        tagName: 'span',
                        className: 'accordionItem__label',
                        value: attributes.title,
                        onChange: (title) => setAttributes({ title }),
                        placeholder: 'Title',
                        allowedFormats: ['core/bold', 'core/italic'],
                    }),
                    PLUS
                ),
                el('div', innerBlocksProps)
            );
        },

        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
