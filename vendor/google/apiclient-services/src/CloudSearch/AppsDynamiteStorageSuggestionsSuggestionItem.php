<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageSuggestionsSuggestionItem extends \Google\Model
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


class_alias(AppsDynamiteStorageSuggestionsSuggestionItem::class, 'Google_Service_CloudSearch_AppsDynamiteStorageSuggestionsSuggestionItem');
