<?php


namespace Google\Service\Docs;

class ShadingSuggestionState extends \Google\Model
{
  
  public $backgroundColorSuggested;

  
  public function setBackgroundColorSuggested($backgroundColorSuggested)
  {
    $this->backgroundColorSuggested = $backgroundColorSuggested;
  }
  
  public function getBackgroundColorSuggested()
  {
    return $this->backgroundColorSuggested;
  }
}


class_alias(ShadingSuggestionState::class, 'Google_Service_Docs_ShadingSuggestionState');
