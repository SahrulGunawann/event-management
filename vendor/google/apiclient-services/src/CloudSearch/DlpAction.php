<?php


namespace Google\Service\CloudSearch;

class DlpAction extends \Google\Model
{
  
  public $actionType;
  
  public $unsafeHtmlMessageBody;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setUnsafeHtmlMessageBody($unsafeHtmlMessageBody)
  {
    $this->unsafeHtmlMessageBody = $unsafeHtmlMessageBody;
  }
  
  public function getUnsafeHtmlMessageBody()
  {
    return $this->unsafeHtmlMessageBody;
  }
}


class_alias(DlpAction::class, 'Google_Service_CloudSearch_DlpAction');
