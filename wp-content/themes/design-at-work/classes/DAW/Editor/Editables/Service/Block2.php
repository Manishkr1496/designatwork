<?php

namespace DAW\Editor\Editables\Service;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block2 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->registerToPageLayout()
            ->enableInlineEditor()
            ->refreshPageOnEdit();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch ($controlName){
            case "Icon": {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption("Edit Header Icon:");
                break;
            }
            case "Header": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('GRAPHIC DESIGN');
                break;
            }
            case "Content": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <p>
                            Did you know 90% of the information comprehended by the human brain consists of visual content?* Good graphic design serves to attract the eye, to augment, amplify or further clarify the accompanying written content and to drive home the brand promise of your product or service. Our team of creative and talented graphic designers relish every opportunity to create the perfect look and feel that clearly sets your company, product or service apart from the competition, and positions you to drive sales and increase market share.
                        </p>
                        <br />
                        <p>
                            Regardless of the project, our team focuses on the quality, creativity and overall effectiveness of their designs. Staying on top of the latest graphic design trends, our designers know when to follow the rules and when to create their own. We offer a complete range of graphic design services including logo, branding, website, collateral, email marketing and more.
                        </p>
                        <div style="padding-top: 10px;" class="fontItalics fsize14">*Source: Visual Teaching Alliance</div>
                    ');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('ServiceBlock2_Renderer');
    }

}