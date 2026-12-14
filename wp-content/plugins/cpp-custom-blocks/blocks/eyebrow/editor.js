(function (blocks, element, blockEditor, components) {
    const el = element.createElement;
    const { RichText, useBlockProps, BlockControls, AlignmentControl, InspectorControls } = blockEditor;
    const { PanelBody, SelectControl } = components;

    const LEVELS = [
        { label: 'Paragraph (p)', value: 'p' },
        { label: 'Heading 1 (h1)', value: 'h1' },
        { label: 'Heading 2 (h2)', value: 'h2' },
        { label: 'Heading 3 (h3)', value: 'h3' },
        { label: 'Heading 4 (h4)', value: 'h4' },
        { label: 'Heading 5 (h5)', value: 'h5' },
        { label: 'Heading 6 (h6)', value: 'h6' },
    ];

    function alignClass(textAlign) {
        return textAlign ? 'has-text-align-' + textAlign : undefined;
    }

    blocks.registerBlockType('cpp/eyebrow', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const blockProps = useBlockProps({ className: alignClass(attributes.textAlign) });

            return el(
                element.Fragment,
                null,
                el(
                    BlockControls,
                    { group: 'block' },
                    el(AlignmentControl, {
                        value: attributes.textAlign,
                        onChange: (textAlign) => setAttributes({ textAlign }),
                    })
                ),
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        { title: 'Eyebrow' },
                        el(SelectControl, {
                            label: 'HTML tag',
                            help: 'Visual style stays the same. Use h1 when this is the page’s main heading.',
                            value: attributes.level,
                            options: LEVELS,
                            onChange: (level) => setAttributes({ level }),
                        })
                    )
                ),
                el(
                    RichText,
                    Object.assign({}, blockProps, {
                        tagName: attributes.level || 'p',
                        value: attributes.content,
                        onChange: (content) => setAttributes({ content }),
                        placeholder: 'Eyebrow text',
                        allowedFormats: ['core/bold', 'core/italic', 'core/link'],
                    })
                )
            );
        },

        save(props) {
            const { attributes } = props;
            const blockProps = blockEditor.useBlockProps.save({ className: alignClass(attributes.textAlign) });

            return el(
                RichText.Content,
                Object.assign({}, blockProps, {
                    tagName: attributes.level || 'p',
                    value: attributes.content,
                })
            );
        },

        transforms: {
            from: [
                {
                    type: 'block',
                    blocks: ['core/paragraph'],
                    transform: (attrs) =>
                        blocks.createBlock('cpp/eyebrow', {
                            content: String(attrs.content ?? ''),
                            textAlign: attrs.align,
                            textColor: attrs.textColor,
                        }),
                },
                {
                    type: 'block',
                    blocks: ['core/heading'],
                    transform: (attrs) =>
                        blocks.createBlock('cpp/eyebrow', {
                            content: String(attrs.content ?? ''),
                            level: 'h' + (attrs.level || 2),
                            textAlign: attrs.textAlign,
                            textColor: attrs.textColor,
                        }),
                },
            ],
            to: [
                {
                    type: 'block',
                    blocks: ['core/paragraph'],
                    transform: (attrs) =>
                        blocks.createBlock('core/paragraph', {
                            content: attrs.content,
                            align: attrs.textAlign,
                        }),
                },
            ],
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components);
