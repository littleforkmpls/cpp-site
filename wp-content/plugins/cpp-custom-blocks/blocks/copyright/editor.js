(function (blocks, element, blockEditor, components, ServerSideRender) {
    const el = element.createElement;
    const { InspectorControls, useBlockProps } = blockEditor;
    const { PanelBody, TextControl } = components;

    blocks.registerBlockType('cpp/copyright', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps();

            return el(
                element.Fragment,
                null,
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        { title: 'Copyright' },
                        el(TextControl, {
                            label: 'First year',
                            type: 'number',
                            value: attributes.startYear,
                            onChange: (value) => setAttributes({ startYear: parseInt(value, 10) || 0 }),
                        }),
                        el(TextControl, {
                            label: 'Name',
                            value: attributes.holder,
                            onChange: (holder) => setAttributes({ holder }),
                        })
                    )
                ),
                el(
                    'div',
                    blockProps,
                    el(ServerSideRender, {
                        block: 'cpp/copyright',
                        attributes: attributes,
                    })
                )
            );
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.serverSideRender);
