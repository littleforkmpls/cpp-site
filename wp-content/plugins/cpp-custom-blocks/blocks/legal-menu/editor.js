(function (blocks, element, blockEditor, ServerSideRender) {
    const el = element.createElement;

    blocks.registerBlockType('cpp/legal-menu', {
        edit(props) {
            const blockProps = blockEditor.useBlockProps();

            return el(
                'div',
                blockProps,
                el(ServerSideRender, {
                    block: 'cpp/legal-menu',
                    attributes: props.attributes,
                })
            );
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.serverSideRender);
