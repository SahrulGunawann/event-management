<?php


namespace Google\Service\CloudSearch;

class AutoCompleteItem extends \Google\Model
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


class_alias(AutoCompleteItem::class, 'Google_Service_CloudSearch_AutoCompleteItem');
