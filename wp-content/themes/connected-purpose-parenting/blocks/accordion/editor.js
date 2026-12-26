(function (blocks, element, blockEditor, components, data) {
    const el = element.createElement;
    const { InspectorControls, useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;
    const { PanelBody, ToggleControl, Button } = components;
    const { useSelect, useDispatch } = data;

    const STARTER = [
        'core/paragraph',
        { content: 'A short paragraph that supports the headline. Add a sentence or two of detail to give the reader context.' },
    ];

    const TEMPLATE = [
        ['cpp/accordion-item', { title: 'Accordion Item Title' }, [STARTER]],
        ['cpp/accordion-item', { title: 'Accordion Item Title' }, [STARTER]],
    ];

    // Editor only: sits below the items, like Testimonials.
    const ADD_STYLE = {
        marginTop: 'var(--wp--preset--spacing--40)',
    };

    blocks.registerBlockType('cpp/accordion', {
        edit(props) {
            const { attributes, setAttributes, clientId, isSelected } = props;
            const { insertBlock } = useDispatch('core/block-editor');

            const { count, hasSelectedChild } = useSelect((select) => {
                const editor = select('core/block-editor');

                return {
                    count: editor.getBlockOrder(clientId).length,
                    hasSelectedChild: editor.hasSelectedInnerBlock(clientId, true),
                };
            }, [clientId]);

            const blockProps = useBlockProps({ className: 'accordion' });
            const innerBlocksProps = useInnerBlocksProps(
                blockProps,
                {
                    allowedBlocks: ['cpp/accordion-item'],
                    template: TEMPLATE,
                    renderAppender: false,
                }
            );

            return el(
                element.Fragment,
                null,
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        { title: 'Accordion' },
                        el(ToggleControl, {
                            label: 'FAQ schema',
                            help: 'Mark these as questions and answers for search engines.',
                            checked: attributes.faqSchema,
                            onChange: (faqSchema) => setAttributes({ faqSchema }),
                        })
                    )
                ),
                el(
                    'div',
                    innerBlocksProps,
                    innerBlocksProps.children,
                    (isSelected || hasSelectedChild) && el(
                        'div',
                        { style: ADD_STYLE },
                        el(
                            Button,
                            {
                                variant: 'primary',
                                onClick: () => insertBlock(blocks.createBlock('cpp/accordion-item'), count, clientId),
                            },
                            'Add item'
                        )
                    )
                )
            );
        },

        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.data);
