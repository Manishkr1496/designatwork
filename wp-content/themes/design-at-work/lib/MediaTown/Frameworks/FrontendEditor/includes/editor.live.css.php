<link href="<?php echo $this->assetsBaseURL ?>/font-awesome/css/font-awesome.min.css" rel="stylesheet" />
<link href="<?php echo $this->assetsBaseURL ?>/animate.css/animate.min.css" rel="stylesheet" />
<style>
    *[data-animation]{ opacity: 0; }
    *[data-animation].animated{ opacity: 1; }
    div.modal[data-modal-manager] div.modal-dialog { padding-top: 0; border-radius: 10px; }
    div.modal[data-modal-manager] div.modal-content { background: none; box-shadow: none; border: none; }
    div.modal[data-modal-manager].modal-fullscreen div.modal-dialog{ position: fixed; top: 0; left: 0; width: 100%; height: 100%; margin: 0; overflow: auto; border-radius: 0; }
    div.modal[data-modal-manager].modal-fullscreen div.modal-content{ max-width: 600px; padding: 25px; margin: auto; box-shadow: none; background: none; }
</style>