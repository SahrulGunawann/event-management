<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1SelectionItem extends \Google\Model
{
  
  public $bottomText;
  
  public $selected;
  
  public $startIconUri;
  
  public $text;
  
  public $value;

  
  public function setBottomText($bottomText)
  {
    $this->bottomText = $bottomText;
  }
  
  public function getBottomText()
  {
    return $this->bottomText;
  }
  
  public function setSelected($selected)
  {
    $this->selected = $selected;
  }
  
  public function getSelected()
  {
    return $this->selected;
  }
  
  public function setStartIconUri($startIconUri)
  {
    $this->startIconUri = $startIconUri;
  }
  
  public function getStartIconUri()
  {
    return $this->startIconUri;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleAppsCardV1SelectionItem::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1SelectionItem');
