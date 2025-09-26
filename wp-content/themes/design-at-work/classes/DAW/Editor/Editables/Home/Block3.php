<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block3 extends EditableAbstract{

    public function __construct($name, $caption)
    {
        parent::__construct($name);
        $this->caption = $caption;
    }

    public function init()
    {
        $this->refreshPageOnEdit(true)
            ->enableInlineEditor()
            ->registerToPageLayout();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case 'CTA1Image': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit CTA#1 Image:');
                break;
            }
            case 'CTA2Image': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit CTA#2 Image:');
                break;
            }
            case 'CTA3Image': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit CTA#3 Image:');
                break;
            }
            case 'CTA4Image': {
                $control = $this->addControl(new ImageUploader($controlName))->setCaption('Edit CTA#4 Image:');
                break;
            }
            case 'CTA1Content': {
                $control = $this->addControl(new StandardEditor($controlName))
                    ->setCaption('Edit CTA#1 Content:')
                    ->setValue(
                        '<span class="fontWeightOpenSansBold">Island Famous</span>
                        <br />
                        <p>
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                        </p>
                        <br />'
                    );
                break;
            }
            case 'CTA2Content': {
                $control = $this->addControl(new StandardEditor($controlName))
                    ->setCaption('Edit CTA#2 Content')
                    ->setValue(
                        '<span class="fontWeightOpenSansBold">Island Famous</span>
                        <br />
                        <p>
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                        </p>
                        <br />'
                    );
                break;
            }
            case 'CTA3Content': {
                $control = $this->addControl(new StandardEditor($controlName))
                    ->setCaption('Edit CTA#3 Content')
                    ->setValue(
                        '<span class="fontWeightOpenSansBold">Island Famous</span>
                        <br />
                        <p>
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                        </p>
                        <br />'
                    );
                break;
            }
            case 'CTA4Content': {
                $control = $this->addControl(new StandardEditor($controlName))
                    ->setCaption('Edit CTA#4 Content')
                    ->setValue(
                        '<span class="fontWeightOpenSansBold">Island Famous</span>
                        <br />
                        <p>
                            Galveston restaurant and bar venue needed
                            a cohesive brand to pull their multiple venues together and bring in seawall visitors.
                        </p>
                        <br />'
                    );
                break;
            }
            case 'CTA1Link': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit CTA#1 Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
            case 'CTA2Link': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit CTA#2 Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
            case 'CTA3Link': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit CTA#3 Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
            case 'CTA4Link': {
                $control = $this->addControl(new Textbox($controlName))
                    ->setCaption('Edit CTA#4 Link: <small>( Must start with http:// | https:// )</small>')
                    ->setValue('#');
                break;
            }
            case 'ViewMoreLink': {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption('Edit View More Link:')
                    ->setLinkCaption('View More')
                    ->setURL('#');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('HomeBlock3_Renderer');
    }

}