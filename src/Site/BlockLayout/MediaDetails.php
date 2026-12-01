<?php
namespace PageBlocks\Site\BlockLayout;

use Omeka\Site\BlockLayout\AbstractBlockLayout;
use Omeka\Site\BlockLayout\TemplateableBlockLayoutInterface;
use Omeka\Api\Representation\SiteRepresentation;
use Omeka\Api\Representation\SitePageRepresentation;
use Omeka\Api\Representation\SitePageBlockRepresentation;
use Laminas\Form\FormElementManager;
use Laminas\View\Renderer\PhpRenderer;
use PageBlocks\Form\MediaDetailsForm;

class MediaDetails extends AbstractBlockLayout implements TemplateableBlockLayoutInterface
{
    /**
     * @var FormElementManager
     */
    protected $formElementManager;
    
    /**
     * @param FormElementManager $formElementManager
     */
    public function __construct(FormElementManager $formElementManager)
    {
        $this->formElementManager = $formElementManager;
    }
    
    public function getLabel()
    {
        return 'Media embed + details'; // @translate
    }
    
    public function prepareForm(PhpRenderer $view)
    {
        $view->headScript()->appendFile($view->assetUrl('js/media-details.js', 'PageBlocks'));
    }

    public function form(PhpRenderer $view, SiteRepresentation $site,
        SitePageRepresentation $page = null, SitePageBlockRepresentation $block = null
    ) {        
        $form = $this->formElementManager->get(MediaDetailsForm::class);
            
        if ($block && $block->data()) {
            $form->populateValues([
                'o:block[__blockIndex__][o:data][show_heading]' => $block->dataValue('show_heading'),
                'o:block[__blockIndex__][o:data][properties]' => $block->dataValue('properties')
            ]);
        }
        
        $html = $view->blockAttachmentsForm($block);
        $html .= '<a href="#" class="collapse" aria-label="collapse"><h4>' . $view->translate('Options') . '</h4></a>';
        $html .= '<div class="collapsible">';
        $html .= $view->formCollection($form);
        $html .= '</div>';
        
        return $html;
    }

    public function render(
    PhpRenderer $view,
    SitePageBlockRepresentation $block,
    $templateViewScript = 'common/block-layout/media-details'
    ) {
        return $view->partial($templateViewScript, [
            'block' => $block,
            'attachments' => $block->attachments(),
            'showHeading' => $block->dataValue('show_heading'),
            'properties' => $block->dataValue('properties')
        ]);
    }
}
?>