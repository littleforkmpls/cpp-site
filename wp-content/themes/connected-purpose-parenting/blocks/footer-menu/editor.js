(function (blocks, element, blockEditor, ServerSideRender) {
    const el = element.createElement;

    blocks.registerBlockType('cpp/footer-menu', {
        edit(props) {
            const blockProps = blockEditor.useBlockProps();

            return el(
                'div',
                blockProps,
                el(ServerSideRender, {
                    block: 'cpp/footer-menu',
                    attributes: props.attributes,
                })
            );
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.serverSideRender);
