<?php

namespace DAW\Editor\Editables\Landing;

use MediaTown\Frameworks\FrontendEditor\Controls\ImageUploader;
use MediaTown\Frameworks\FrontendEditor\Controls\InlineEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Link;
use MediaTown\Frameworks\FrontendEditor\Controls\StandardEditor;
use MediaTown\Frameworks\FrontendEditor\Controls\Textbox;
use MediaTown\Frameworks\FrontendEditor\Controls\ColorPicker;
use \MediaTown\Frameworks\FrontendEditor\Controls\DataList\Manager;
use MediaTown\Frameworks\FrontendEditor\EditableAbstract;

class Block7 extends EditableAbstract
{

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
        switch ($controlName) {
            case 'BackgroundColor': {
                $control = $this->addControl(new ColorPicker($controlName))
                    ->setCaption('Edit Background Color:');
                break;
            }
            case 'Heading': {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <h2 class="heading">
                            HOW WE CAN HELP
                        </h2>
                    ');
                break;
            }
            case 'BlockContentList': {
    			$control = $blockContentList = new Manager($controlName,[
                    Manager::FEATURE_HEADER,
                    Manager::FEATURE_CONTENT,
                    Manager::FEATURE_LINK_URL
                ]);
                $blockContentList->setFeatureCaption( Manager::FEATURE_HEADER, "Title:")
                    ->setFeatureCaption( Manager::FEATURE_CONTENT, "Description:")
                    ->setFeatureCaption( Manager::FEATURE_LINK_URL, "Link URL:");
                $this->addControl($blockContentList)->setCaption("Block Content List:");
    			break;
    		}
            case 'Book15MinChat': {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption("Edit Book A 15 Min Chat:")
                    ->setLinkCaption('book a 15 min chat')
                    ->setURL('#');
                break;
            }
            case 'learnMoreAboutUs': {
                $control = $this->addControl(new Link($controlName))
                    ->setCaption("Edit Learn More About Us:")
                    ->setLinkCaption('learn more about us')
                    ->setURL('#');
                break;
            }
            case 'FacebookLinkUrl': {
                $control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox($controlName))
                    ->setCaption('<h4>Update Social Links: </h4> <i class="fa fa-facebook-square"></i> Facebook Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
                break;
            }
            case 'TwitterLinkUrl': {
                $control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox($controlName))
                    ->setCaption('<i class="fa fa-twitter-square"></i> Twitter Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
                break;
            }
            case 'LinkedInLinkUrl': {
                $control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox($controlName))
                    ->setCaption('<i class="fa fa-linkedin-square"></i> LinkedIn Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
                break;
            }
            case 'InstagramLinkUrl': {
                $control = $this->addControl(new \MediaTown\Frameworks\FrontendEditor\Controls\Textbox($controlName))
                    ->setCaption('<i class="fa fa-instagram"></i> Instagram Link URL: <span class="label label-default"><small>Must start with http:// | https://</small></span>');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('LandingBlock7_Renderer');
    }
}