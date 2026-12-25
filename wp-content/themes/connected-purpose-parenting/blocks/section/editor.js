(function (blocks, element, blockEditor, components) {
    const el = element.createElement;
    const { InspectorControls, useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;
    const { PanelBody, SelectControl } = components;

    const TEMPLATE = [
        ['core/heading', { content: 'Content Headline' }],
        ['core/paragraph', { content: 'A short paragraph that supports the headline. Add a sentence or two of detail to give the reader context.' }],
    ];

    blocks.registerBlockType('cpp/section', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const theme = attributes.theme || 'light';
            const width = attributes.width === 'wide' ? 'wide' : 'narrow';
            const textAlign = attributes.textAlign === 'center' ? 'center' : 'left';

            const blockProps = useBlockProps({
                className: [
                    'section',
                    theme !== 'light' ? 'section--theme' + theme.charAt(0).toUpperCase() + theme.slice(1) : '',
                    theme === 'teal' || theme === 'ink' ? 'section--dark' : '',
                    width === 'wide' ? 'section--widthWide' : '',
                    textAlign === 'center' ? 'section--alignCenter' : '',
                ]
                    .filter(Boolean)
                    .join(' '),
            });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'section__inner is-layout-flow' },
                { template: TEMPLATE }
            );

            return el(
                element.Fragment,
                null,
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        { title: 'Section' },
                        el(SelectControl, {
                            label: 'Theme',
                            value: theme,
                            options: [
                                { label: 'Light', value: 'light' },
                                { label: 'Sand', value: 'sand' },
                                { label: 'Teal', value: 'teal' },
                                { label: 'Ink', value: 'ink' },
                            ],
                            onChange: (value) => setAttributes({ theme: value }),
                        }),
                        el(SelectControl, {
                            label: 'Width',
                            value: width,
                            options: [
                                { label: 'Narrow (reading)', value: 'narrow' },
                                { label: 'Wide', value: 'wide' },
                            ],
                            onChange: (value) => setAttributes({ width: value }),
                        }),
                        el(SelectControl, {
                            label: 'Alignment',
                            value: textAlign,
                            options: [
                                { label: 'Left', value: 'left' },
                                { label: 'Center', value: 'center' },
                            ],
                            onChange: (value) => setAttributes({ textAlign: value }),
                        })
                    )
                ),
                el('section', blockProps, el('div', innerBlocksProps))
            );
        },
        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components);
