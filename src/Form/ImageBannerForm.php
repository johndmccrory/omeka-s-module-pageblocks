<?php

namespace PageBlocks\Form;

use Laminas\Form\Element;
use Laminas\Form\Fieldset;
use Omeka\Form\Element as OmekaElement;

class ImageBannerForm extends Fieldset
{
    public function init()
    {
        $prefix = 'o:block[__blockIndex__][o:data]';

        // Heading
        $this->add([
            'name' => $prefix . '[header]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Heading',
            ],
        ]);

        // Subheading
        $this->add([
            'name' => $prefix . '[subheader]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Subheading',
            ],
        ]);

        // Introductory text
        $this->add([
            'name' => $prefix . '[body_text]',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => 'Text',
                'info' => 'Introductory text for the split banner. Separate paragraphs with a blank line.',
            ],
            'attributes' => [
                'rows' => 6,
            ],
        ]);

        // Responsive image assets
        $images = [
            'image' => 'Large desktop image (2000px)',
            'image_laptop' => 'Small desktop image (1600px)',
            'image_tablet' => 'Tablet image (1200px)',
            'image_mobile' => 'Mobile image (600px)',
        ];

        foreach ($images as $key => $label) {
            $this->add([
                'name' => $prefix . '[' . $key . ']',
                'type' => OmekaElement\Asset::class,
                'options' => [
                    'label' => $label,
                ],
                'attributes' => [
                    'required' => $key === 'image',
                ],
            ]);
        }

        // Alternative text
        $this->add([
            'name' => $prefix . '[alt_text]',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Alternative text',
                'info' => 'Describe the image for screen reader users.',
            ],
        ]);

        // Caption
        $this->add([
            'name' => $prefix . '[caption]',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => 'Caption / attribution',
            ],
            'attributes' => [
                'rows' => 3,
            ],
        ]);

        // Overlay tint
        $this->add([
            'name' => $prefix . '[tint]',
            'type' => Element\Select::class,
            'options' => [
                'label' => 'Overlay tint',
                'value_options' => [
                    'dark' => 'Dark',
                    'light' => 'Light',
                ],
            ],
        ]);
    }
}