<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ButtonList extends \Google\Collection
{
  protected $collection_key = 'buttons';
  protected $buttonsType = GoogleAppsCardV1Button::class;
  protected $buttonsDataType = 'array';

  
  public function setButtons($buttons)
  {
    $this->buttons = $buttons;
  }
  
  public function getButtons()
  {
    return $this->buttons;
  }
}


class_alias(GoogleAppsCardV1ButtonList::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ButtonList');
