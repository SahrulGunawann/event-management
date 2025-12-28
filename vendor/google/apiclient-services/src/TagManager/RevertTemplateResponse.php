<?php


namespace Google\Service\TagManager;

class RevertTemplateResponse extends \Google\Model
{
  protected $templateType = CustomTemplate::class;
  protected $templateDataType = '';

  
  public function setTemplate(CustomTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(RevertTemplateResponse::class, 'Google_Service_TagManager_RevertTemplateResponse');
