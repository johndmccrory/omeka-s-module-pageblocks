<?php

namespace PageBlocks\Site\BlockLayout;

use Omeka\Site\BlockLayout\AbstractBlockLayout;
use Omeka\Site\BlockLayout\TemplateableBlockLayoutInterface;
use Omeka\Api\Representation\SiteRepresentation;
use Omeka\Api\Representation\SitePageRepresentation;
use Omeka\Api\Representation\SitePageBlockRepresentation;
use Omeka\Api\Exception\NotFoundException;
use Laminas\Form\FormElementManager;
use Laminas\View\Renderer\PhpRenderer;
use PageBlocks\Form\ImageBannerForm;

class ImageBanner extends AbstractBlockLayout
    implements TemplateableBlockLayoutInterface
{
    protected $formElementManager;

    public function __construct(
        FormElementManager $formElementManager
    ) {
        $this->formElementManager = $formElementManager;
    }

    public function getLabel()
    {
        return 'Image banner'; // @translate
    }

    public function form(
        PhpRenderer $view,
        SiteRepresentation $site,
        SitePageRepresentation $page = null,
        SitePageBlockRepresentation $block = null
    ) {
        $form = $this->formElementManager->get(
            ImageBannerForm::class
        );

        if ($block && $block->data()) {
            $values = [];

            $fields = [
                'header',
                'subheader',
                'image',
                'image_laptop',
                'image_tablet',
                'image_mobile',
                'alt_text',
                'caption',
                'tint',
            ];

            foreach ($fields as $field) {
                $values[
                    'o:block[__blockIndex__][o:data]['
                    . $field . ']'
                ] = $block->dataValue($field);
            }

            $form->populateValues($values);
        }

        return $view->formCollection($form);
    }

    public function render(
        PhpRenderer $view,
        SitePageBlockRepresentation $block,
        $templateViewScript = 'common/block-layout/image-banner'
    ) {
        $images = [];

        $imageFields = [
            'desktop' => 'image',
            'laptop' => 'image_laptop',
            'tablet' => 'image_tablet',
            'mobile' => 'image_mobile',
        ];

        foreach ($imageFields as $size => $field) {

            $assetId = $block->dataValue($field);

            $images[$size] = null;

            if (!$assetId) {
                continue;
            }

            try {
                $asset = $view->api()
                    ->read('assets', $assetId)
                    ->getContent();

                if (strpos($asset->mediaType(), 'image/') === 0) {
                    $images[$size] = $asset;
                }

            } catch (NotFoundException $e) {
                // Asset may have been deleted.
                continue;
            }
        }

        return $view->partial($templateViewScript, [
            'block' => $block,
            'header' => $block->dataValue('header'),
            'subheader' => $block->dataValue('subheader'),

            // Retain original field for compatibility.
            'image' => $block->dataValue('image'),

            // Responsive image representations.
            'images' => $images,

            'altText' => $block->dataValue('alt_text'),
            'caption' => $block->dataValue('caption'),
            'tint' => $block->dataValue('tint'),
        ]);
    }
}