(function (blocks, element, blockEditor, components, data) {
    const el = element.createElement;
    const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps, useInnerBlocksProps, InnerBlocks } = blockEditor;
    const { PanelBody, Button, FocalPointPicker, SelectControl } = components;
    const { useSelect } = data;

    const ALLOWED_BLOCKS = ['cpp/eyebrow', 'core/heading', 'core/paragraph', 'core/list', 'core/buttons'];

    const TEMPLATE = [
        ['core/heading', { level: 2, content: 'Spotlight Headline' }],
        ['core/paragraph', { content: 'A short paragraph that supports the headline. Add a sentence or two of detail to give the reader context.' }],
        ['core/buttons', {}, [['core/button', { text: 'Learn More' }]]],
    ];

    // The sidebar spaces WordPress controls itself; these add the same 16px
    // below the parts it doesn't (the image buttons and the focal point).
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

    const PLACEHOLDER_STYLE = {
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'center',
        minHeight: '320px',
        border: '1px dashed currentColor',
    };

    function percent(value) {
        return Math.round((typeof value === 'number' ? value : 0.5) * 10000) / 100 + '%';
    }

    blocks.registerBlockType('cpp/spotlight', {
        edit(props) {
            const { attributes, setAttributes } = props;
            const shape = attributes.imageShape || 'original';
            const isCropped = shape !== 'original';
            const width = ['small', 'large'].includes(attributes.imageWidth) ? attributes.imageWidth : 'medium';
            const position = attributes.mediaPosition === 'right' ? 'right' : 'left';
            const focal = attributes.focalPoint || { x: 0.5, y: 0.5 };

            const media = useSelect(
                (select) => (attributes.mediaId ? select('core').getMedia(attributes.mediaId) : null),
                [attributes.mediaId]
            );
            const sizes = media && media.media_details && media.media_details.sizes;
            const url = media ? (sizes && sizes.large ? sizes.large.source_url : media.source_url) : '';

            const blockProps = useBlockProps({
                className: [
                    'spotlight',
                    isCropped ? 'spotlight--shape' + shape.charAt(0).toUpperCase() + shape.slice(1) : '',
                    width !== 'medium' ? 'spotlight--width' + width.charAt(0).toUpperCase() + width.slice(1) : '',
                    position === 'right' ? 'spotlight--mediaRight' : '',
                ]
                    .filter(Boolean)
                    .join(' '),
            });
            const innerBlocksProps = useInnerBlocksProps(
                { className: 'spotlight__content is-layout-flow' },
                { template: TEMPLATE, allowedBlocks: ALLOWED_BLOCKS }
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
                        { title: 'Image' },
                        el(
                            'div',
                            { style: PANEL_ROW_STYLE },
                            pickButton(attributes.mediaId ? 'Replace image' : 'Select image', 'secondary'),
                            attributes.mediaId
                                ? el(
                                      Button,
                                      {
                                          variant: 'link',
                                          isDestructive: true,
                                          onClick: () => setAttributes({ mediaId: 0 }),
                                      },
                                      'Remove image'
                                  )
                                : el('p', { style: { margin: 0 } }, 'Without an image, the text shows as one centered column on the site.')
                        ),
                        el(SelectControl, {
                            label: 'Image shape',
                            help: isCropped ? 'Crops the image to fit. Use the focal point to choose what stays in view.' : 'Shows the whole image, no cropping.',
                            value: shape,
                            options: [
                                { label: 'Original', value: 'original' },
                                { label: 'Portrait (3:4)', value: 'portrait' },
                                { label: 'Square (1:1)', value: 'square' },
                                { label: 'Landscape (4:3)', value: 'landscape' },
                            ],
                            onChange: (imageShape) => setAttributes({ imageShape }),
                        }),
                        url && isCropped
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
                            label: 'Image width',
                            value: width,
                            options: [
                                { label: 'Small', value: 'small' },
                                { label: 'Medium', value: 'medium' },
                                { label: 'Large', value: 'large' },
                            ],
                            onChange: (imageWidth) => setAttributes({ imageWidth }),
                        }),
                        el(SelectControl, {
                            label: 'Image side',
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
                    'div',
                    blockProps,
                    el(
                        'div',
                        { className: 'spotlight__media' },
                        url
                            ? el('img', {
                                  className: 'spotlight__img',
                                  src: url,
                                  alt: '',
                                  style: isCropped ? { objectPosition: percent(focal.x) + ' ' + percent(focal.y) } : undefined,
                              })
                            : el('div', { style: PLACEHOLDER_STYLE }, pickButton('Select image', 'primary'))
                    ),
                    el('div', innerBlocksProps)
                )
            );
        },
        save() {
            return el(InnerBlocks.Content);
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.data);
