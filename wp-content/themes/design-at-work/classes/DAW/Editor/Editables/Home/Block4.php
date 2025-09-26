<?php

namespace DAW\Editor\Editables\Home;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block4 extends EditableAbstract{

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
            case 'Header': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('The right formula for helping you <span class="fontWeightOpenSansBold">grow your baby</span> includes:');
                break;
            }
            case 'Icon1Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Info Icon #1:');
                break;
            }
            case 'Icon2Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Info Icon #2:');
                break;
            }
            case 'Icon3Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Info Icon #3:');
                break;
            }
            case 'Icon4Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Info Icon #4:');
                break;
            }
            case 'Icon5Image': {
                $control = $this->addControl(new ImageUploader($controlName))
                    ->setCaption('Edit Info Icon #5:');
                break;
            }
            case 'Icon1Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Advertising + BRANDING + marketing');
                break;
            }
            case 'Icon2Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Account management');
                break;
            }
            case 'Icon3Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Public Relations + Copywriting');
                break;
            }
            case 'Icon4Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Graphic Design + Branding');
                break;
            }
            case 'Icon5Content': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('Website + SEO');
                break;
            }
            case 'BottomContent': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('<span class="fontWeightOpenSansBold">MEET KIRBY.</span> He has served as Design At Work\'s official "Grow Your Baby" mascot since 2009.');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('HomeBlock4_Renderer');
    }

}