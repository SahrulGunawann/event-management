<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1SuggestionItem extends \Google\Model
{
  
  public $text;

  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleAppsCardV1SuggestionItem::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1SuggestionItem');
