<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedSuggestionsSuggestionItem extends \Google\Model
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


class_alias(AppsDynamiteSharedSuggestionsSuggestionItem::class, 'Google_Service_CloudSearch_AppsDynamiteSharedSuggestionsSuggestionItem');
