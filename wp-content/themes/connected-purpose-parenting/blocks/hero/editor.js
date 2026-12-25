(function (blocks, element, blockEditor, components, data) {
    const el = element.createElement;
    const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;
    const { PanelBody, Button, FocalPointPicker, SelectControl } = components;
    const { useSelect } = data;

    const TEMPLATE = [
        ['cpp/eyebrow', { content: 'Eyebrow text', level: 'h1', textColor: 'accent-2' }],
        ['core/heading', { level: 2, fontSize: 'xxx-large', content: 'Hero Headline' }],
        ['core/paragraph', { content: 'A short paragraph that supports the headline. Add a sentence or two of detail to give the reader context.' }],
        ['core/buttons', {}, [['core/button', { text: 'Learn More' }]]],
    ];

    // The sidebar spaces WordPress controls itself; these add the same 16px
    // below the parts it doesn't (the photo buttons and the focal point).
    const PANEL_ROW_STYLE = {
        display: 'flex',
        flexWrap: 'wrap',
        alignItems: 'center',
        gap: '12px',
        marginBottom: '16px',
    };

    const PANEL_SPACER_STYLE = {
        marginBottom: '16px',
    };

    // Empty photo area in the editor, matching Spotlight's. It sits in the
    // photo's grid column, not the full-bleed photo area behind the text.
    const PLACEHOLDER_STYLE = {
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        minHeight: '320px',
        marginBlock: 'var(--wp--preset--spacing--60)',
        border: '1px dashed currentColor',
    };

    function percent(value, fallback) {
        return Math.round((typeof value === 'number' ? value : fallback) * 10000) / 100 + '%';
    }

    blocks.registerBlockType('cpp/hero', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const focal = attributes.focalPoint || { x: 0.5, y: 0.25 };
            const position = attributes.mediaPosition === 'right' ? 'right' : 'left';

            const media = useSelect(
                (select) => (attributes.mediaId ? select('core').getMedia(attributes.mediaId) : null),
                [attributes.mediaId]
            );
            const sizes = media && media.media_details && media.media_details.sizes;
            const url = media ? (sizes && sizes.large ? sizes.large.source_url : media.source_url) : '';

            const blockProps = useBlockProps({ className: position === 'right' ? 'hero hero--mediaRight' : 'hero' });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'hero__content is-layout-flow' },
                { template: TEMPLATE, allowedBlocks: ['cpp/eyebrow', 'core/heading', 'core/paragraph', 'core/buttons'] }
            );

            const pickButton = (label, variant) =>
                el(
                    MediaUploadCheck,
                    null,
                    el(MediaUpload, {
                        allowedTypes: ['image'],
                        value: attributes.mediaId,
                        onSelect: (picked) => setAttributes({ mediaId: picked.id }),
                        render: ({ open }) => el(Button, { variant: variant, onClick: open }, label),
                    })
                );

            return el(
                element.Fragment,
                null,
                el(
                    InspectorControls,
                    null,
                    el(
                        PanelBody,
                        { title: 'Photo' },
                        el(
                            'div',
                            { style: PANEL_ROW_STYLE },
                            pickButton(attributes.mediaId ? 'Replace photo' : 'Select photo', 'secondary'),
                            attributes.mediaId
                                ? el(
                                      Button,
                                      {
                                          variant: 'link',
                                          isDestructive: true,
                                          onClick: () => setAttributes({ mediaId: 0 }),
                                      },
                                      'Remove photo'
                                  )
                                : null
                        ),
                        url
                            ? el(
                                  'div',
                                  { style: PANEL_SPACER_STYLE },
                                  el(FocalPointPicker, {
                                      label: 'Focal point',
                                      url: url,
                                      value: focal,
                                      onChange: (focalPoint) => setAttributes({ focalPoint }),
                                  })
                              )
                            : null,
                        el(SelectControl, {
                            label: 'Photo side',
                            value: position,
                            options: [
                                { label: 'Left', value: 'left' },
                                { label: 'Right', value: 'right' },
                            ],
                            onChange: (mediaPosition) => setAttributes({ mediaPosition }),
                        })
                    )
                ),
                el(
                    'section',
                    blockProps,
                    el(
                        'div',
                        { className: 'hero__inner' },
                        url
                            ? el(
                                  'div',
                                  { className: 'hero__media' },
                                  el('img', {
                                      className: 'hero__img',
                                      src: url,
                                      alt: '',
                                      style: { objectPosition: percent(focal.x, 0.5) + ' ' + percent(focal.y, 0.25) },
                                  })
                              )
                            : el('div', { style: PLACEHOLDER_STYLE }, pickButton('Select photo', 'primary')),
                        el('div', innerBlocksProps)
                    )
                )
            );
        },
        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.data);
