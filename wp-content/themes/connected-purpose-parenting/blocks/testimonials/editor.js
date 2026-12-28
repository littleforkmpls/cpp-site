(function (blocks, element, blockEditor, components, data) {
    const el = element.createElement;
    const { useState, useEffect } = element;
    const { useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;
    const { Button } = components;
    const { useSelect, useDispatch } = data;

    const STARTER = {
        quote: 'A short quote from a client. Add a sentence or two about their experience.',
        name: 'Client Name',
    };

    const TEMPLATE = [
        ['cpp/testimonial', STARTER],
        ['cpp/testimonial', STARTER],
    ];

    // Same as the chevron in inc/theme-icons.php.
    const CHEVRON = el(
        'svg',
        {
            className: 'icon icon--chevron',
            width: 12,
            height: 12,
            viewBox: '0 0 12 12',
            fill: 'none',
            stroke: 'currentColor',
            strokeWidth: 1.5,
            'aria-hidden': true,
            focusable: false,
        },
        el('path', { d: 'M3 4.5l3 3 3-3' })
    );

    // Editor only: spans the grid so it sits on its own row below.
    const ADD_STYLE = {
        gridColumn: '1 / -1',
        marginTop: 'var(--wp--preset--spacing--40)',
        textAlign: 'center',
    };

    blocks.registerBlockType('cpp/testimonials', {
        edit(props) {
            const { clientId, isSelected } = props;
            const { insertBlock } = useDispatch('core/block-editor');

            const { order, selectedChild, hasSelectedChild } = useSelect((select) => {
                const editor = select('core/block-editor');
                const childIds = editor.getBlockOrder(clientId);
                const selected = editor.getSelectedBlockClientId();
                const child = selected && (childIds.includes(selected)
                    ? selected
                    : editor.getBlockParents(selected).find((id) => childIds.includes(id)));

                return {
                    order: childIds,
                    selectedChild: child || null,
                    hasSelectedChild: editor.hasSelectedInnerBlock(clientId, true),
                };
            }, [clientId]);

            // Shows one testimonial at a time, like the front end. Selecting
            // one (in the canvas or List View) brings it into view.
            const [activeId, setActiveId] = useState(null);

            useEffect(() => {
                if (selectedChild) {
                    setActiveId(selectedChild);
                }
            }, [selectedChild]);

            const current = order.includes(activeId) ? activeId : order[0];
            const index = order.indexOf(current);
            const step = (delta) => setActiveId(order[(index + delta + order.length) % order.length]);

            const blockProps = useBlockProps({ className: 'testimonials' });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'testimonials__track' },
                {
                    allowedBlocks: ['cpp/testimonial'],
                    template: TEMPLATE,
                    renderAppender: false,
                }
            );

            const hideOthers = current
                ? '[data-block="' + clientId + '"] .testimonials__track > [data-block]:not([data-block="' + current + '"]) { display: none; }'
                : '';

            const arrow = (direction, label, delta) => el(
                'button',
                {
                    type: 'button',
                    className: 'testimonials__arrow testimonials__arrow--' + direction,
                    onClick: () => step(delta),
                },
                el('span', { className: 'isVisuallyHidden' }, label),
                CHEVRON
            );

            return el(
                'div',
                blockProps,
                el('style', null, hideOthers),
                el('div', { className: 'testimonials__viewport' }, el('div', innerBlocksProps)),
                order.length > 1 && arrow('prev', 'Previous testimonial', -1),
                order.length > 1 && arrow('next', 'Next testimonial', 1),
                (isSelected || hasSelectedChild) && el(
                    'div',
                    { style: ADD_STYLE },
                    el(
                        Button,
                        {
                            variant: 'primary',
                            onClick: () => insertBlock(blocks.createBlock('cpp/testimonial'), order.length, clientId),
                        },
                        'Add testimonial'
                    )
                )
            );
        },

        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.data);
