<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1CardAction extends \Google\Model
{
  
  public $actionLabel;
  protected $onClickType = GoogleAppsCardV1OnClick::class;
  protected $onClickDataType = '';

  
  public function setActionLabel($actionLabel)
  {
    $this->actionLabel = $actionLabel;
  }
  
  public function getActionLabel()
  {
    return $this->actionLabel;
  }
  
  public function setOnClick(GoogleAppsCardV1OnClick $onClick)
  {
    $this->onClick = $onClick;
  }
  
  public function getOnClick()
  {
    return $this->onClick;
  }
}


class_alias(GoogleAppsCardV1CardAction::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1CardAction');
