(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { useBlockProps } = blockEditor;

    blocks.registerBlockType('cpp/archive-title', {
        // The real title comes from render.php on the front end.
        edit() {
            const blockProps = useBlockProps({ className: 'hero hero--noMedia' });

            return el(
                'section',
                blockProps,
                el(
                    'div',
                    { className: 'hero__inner' },
                    el(
                        'div',
                        { className: 'hero__content is-layout-flow' },
                        el('h1', { className: 'wp-block-heading' }, 'Archive Title')
                    )
                )
            );
        },

        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
