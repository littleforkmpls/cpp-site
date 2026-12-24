(function (blocks, element, blockEditor, ServerSideRender) {
    const el = element.createElement;

    blocks.registerBlockType('cpp/copyright', {
        edit() {
            const blockProps = blockEditor.useBlockProps();

            return el('div', blockProps, el(ServerSideRender, { block: 'cpp/copyright' }));
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.serverSideRender);
