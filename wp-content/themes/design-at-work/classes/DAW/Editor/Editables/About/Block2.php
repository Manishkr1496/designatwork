<?php

namespace DAW\Editor\Editables\About;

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
            ->refreshPageOnEdit()
            ->enableInlineEditor();
    }

    protected function getControlFromFactory($controlName)
    {
        $control = null;
        switch($controlName){
            case "Content": {
                $control = $this->addControl(new InlineEditor($controlName))
                    ->setOriginalValue('
                        <p>
                            For more than 25 years, we\'ve helped hundreds of companies grow their business - their baby - by not only acting as their outsourced marketing department, but by becoming part of their team.
                        </p>
                        <br />
                        <img src="assets/images/how-do-it/win-it-logo.png" alt="image" class="img-responsive pull-right" style="margin: 25px; margin-top: 0;" />
                        <p>
                            Everyone at Design At Work lives by a central principle: <span class="fontWeightOpenSansBold" style="color: #00929f;">[ in it to win it ]</span>. More than a motto, it shapes how we do business. From day one, we work to know your business and use our talents to market it effectively. Your goals become our goals. We adapt to your needs and priorities. We respond quickly - doing what we say we\'re going to do while going above and beyond to make sure you\'re happy.
                        </p>
                        <br />
                        <p>
                            We\'re incredibly passionate about working to make your company look and be its best because we truly love what we do. Each of our team members - the writers, designers, web developers and account directors - is a master of his or her craft who takes enormous pride in their work. To help make sure their talents are put to the best use, we\'ve developed a proven process that guides our approach, and becomes the special formula for your company\'s success.
                        </p>
                    ');
                break;
            }
        }
        $this->getPage()->save();
        return $control;
    }

    public function render()
    {
        parent::renderEditable('AboutBlock2_Renderer');
    }

}