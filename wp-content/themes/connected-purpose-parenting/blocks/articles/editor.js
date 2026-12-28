(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { useBlockProps } = blockEditor;

    // A stand-in item; the real ones come from render.php on the front end.
    const item = (horizontal) => el(
        'div',
        { className: 'collection__item' },
        el(
            'div',
            { className: 'collection__item__link' },
            el(
                'div',
                { className: horizontal ? 'card card--layoutHorizontal' : 'card' },
                el('div', { className: 'card__media has3x2Image' }),
                el(
                    'div',
                    { className: 'card__content' },
                    el(
                        'div',
                        { className: 'stack stack--all--space-100' },
                        el('div', { className: 'stack__node' }, el('span', { className: 'txt txt--p2' }, 'Date')),
                        el('div', { className: 'stack__node' }, el('h2', { className: horizontal ? 'txt txt--h2' : 'txt txt--h3' }, 'Article Title'))
                    )
                )
            )
        )
    );

    blocks.registerBlockType('cpp/articles', {
        edit() {
            const blockProps = useBlockProps({ className: 'section section--themeLight section--widthWide' });

            return el(
                'section',
                blockProps,
                el(
                    'div',
                    { className: 'section__inner' },
                    el(
                        'div',
                        { className: 'stack stack--all--space-500' },
                        el('div', { className: 'stack__node' }, el('div', { className: 'collection collection--1up' }, item(true))),
                        el('div', { className: 'stack__node' }, el('div', { className: 'collection' }, item(), item(), item()))
                    )
                )
            );
        },

        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
