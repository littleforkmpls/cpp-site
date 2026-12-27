(function (blocks, element, blockEditor) {
    const el = element.createElement;
    const { useBlockProps } = blockEditor;

    // A stand-in card; the real cards come from render.php on the front end.
    const card = (layout) => el(
        'article',
        { className: layout ? 'card card--layoutHorizontal' : 'card' },
        el(
            'div',
            { className: 'card__link' },
            el('div', { className: 'card__media' }),
            el(
                'div',
                { className: 'card__body' },
                el('span', { className: 'card__meta' }, 'Date'),
                el('h2', { className: 'card__title' }, 'Article Title')
            )
        )
    );

    const item = () => el('div', { className: 'collection__item' }, card());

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
                        { className: 'articles' },
                        el('div', { className: 'articles__lead' }, card('horizontal')),
                        el(
                            'div',
                            { className: 'articles__bd' },
                            el('div', { className: 'collection' }, item(), item(), item())
                        )
                    )
                )
            );
        },

        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor);
