(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;

    const STARTER = {
        quote: 'A short quote from a client. Add a sentence or two about their experience.',
        name: 'Client Name',
    };

    const TEMPLATE = [
        ['cpp/testimonial', STARTER],
        ['cpp/testimonial', STARTER],
    ];

    blocks.registerBlockType('cpp/testimonials', {
        edit() {
            const blockProps = useBlockProps({ className: 'testimonials' });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'testimonials__track' },
                {
                    allowedBlocks: ['cpp/testimonial'],
                    template: TEMPLATE,
                }
            );

            return el('div', blockProps, el('div', innerBlocksProps));
        },

        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
