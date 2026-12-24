(function (blocks, element, blockEditor, components, ServerSideRender) {
    const el = element.createElement;
    const { InspectorControls, MediaUpload, MediaUploadCheck, useBlockProps } = blockEditor;
    const { PanelBody, RangeControl, ToggleControl, Button } = components;

    // The logo buttons sit on one row. They're last in the panel, and the
    // sidebar already spaces the toggle above them, so no margin is needed.
    const PANEL_ROW_STYLE = {
        display: 'flex',
        flexWrap: 'wrap',
        alignItems: 'center',
        gap: '12px',
    };

    blocks.registerBlockType('cpp/logo', {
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
                        { title: 'Logo' },
                        el(RangeControl, {
                            label: 'Width (px)',
                            value: attributes.width,
                            min: 40,
                            max: 600,
                            onChange: (width) => setAttributes({ width: width || 200 }),
                        }),
                        el(ToggleControl, {
                            label: 'Link to home',
                            checked: attributes.isLink,
                            onChange: (isLink) => setAttributes({ isLink }),
                        }),
                        el(
                            'div',
                            { style: PANEL_ROW_STYLE },
                            el(
                                MediaUploadCheck,
                                null,
                                el(MediaUpload, {
                                    allowedTypes: ['image/svg+xml'],
                                    value: attributes.mediaId,
                                    onSelect: (media) => setAttributes({ mediaId: media.id }),
                                    render: ({ open }) =>
                                        el(
                                            Button,
                                            { variant: 'secondary', onClick: open },
                                            attributes.mediaId ? 'Replace SVG' : 'Use a different SVG'
                                        ),
                                })
                            ),
                            attributes.mediaId
                                ? el(
                                      Button,
                                      {
                                          variant: 'link',
                                          isDestructive: true,
                                          onClick: () => setAttributes({ mediaId: 0 }),
                                      },
                                      'Use the Site Identity logo'
                                  )
                                : null
                        )
                    )
                ),
                el(
                    'div',
                    blockProps,
                    el(ServerSideRender, {
                        block: 'cpp/logo',
                        attributes: {
                            mediaId: attributes.mediaId,
                            width: attributes.width,
                            isLink: attributes.isLink,
                        },
                    })
                )
            );
        },
        save() {
            return null;
        },
    });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.serverSideRender);
