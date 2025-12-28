<?php


namespace Google\Service\HangoutsChat;

class AccessoryWidget extends \Google\Model
{
  protected $buttonListType = GoogleAppsCardV1ButtonList::class;
  protected $buttonListDataType = '';

  
  public function setButtonList(GoogleAppsCardV1ButtonList $buttonList)
  {
    $this->buttonList = $buttonList;
  }
  
  public function getButtonList()
  {
    return $this->buttonList;
  }
}


class_alias(AccessoryWidget::class, 'Google_Service_HangoutsChat_AccessoryWidget');
